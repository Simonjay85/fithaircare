#!/usr/bin/env bash
# Full-site release operator script. Run from the bundle root with sudo:
#   sudo bash tools/stage-install.sh
#
# Bundle root must contain:
#   manifest                                                  (sha256sum list, relative paths)
#   wp-content/themes/fit-haircare/...
#   wp-content/plugins/fit-commerce/...
#   wp-content/plugins/fit-motohub-connector/...
#   wp-content/plugins/fit-gutenberg/...
#   tools/sample-content.php                                  (staging seed only; never run on production)
#
# The script backs up the database and the three existing code directories
# to /var/backups/fitvn/fullrelease-<UTC timestamp>/ BEFORE touching live,
# then rsyncs the bundle over them with --delete so live matches the bundle
# exactly. Bundle completeness is enforced by `sha256sum -c manifest` below;
# the release operator must still review an rsync dry-run before running.
set -euo pipefail
if [ "$(id -u)" != 0 ]; then echo "Run with sudo: sudo bash tools/stage-install.sh" >&2; exit 1; fi
d=/www/wwwroot/fithaircare.vn
PHP=/www/server/php/85/bin/php
wpcli() { sudo "$PHP" /usr/local/bin/wp --path="$d" --allow-root "$@"; }
test -d "$d/wp-content/themes/fit-haircare"
env_type="$(wpcli eval 'echo wp_get_environment_type();')"
case "$env_type" in staging|production) ;; *) echo "Unexpected environment: $env_type" >&2; exit 1;; esac
test "$(wpcli eval 'echo home_url();')" = https://fithaircare.vn
# fit-preview mu-plugin is a staging affordance; its absence on production is expected.
if [ ! -f "$d/wp-content/mu-plugins/fit-preview.php" ]; then
  echo "WARN: no mu-plugins/fit-preview.php on live (expected on production)"
fi
sha256sum -c manifest --quiet
test -s wp-content/themes/fit-haircare/assets/css/theme.css
test -s wp-content/themes/fit-haircare/assets/js/theme.js
test -s wp-content/themes/fit-haircare/fit-shop/templates/single-product.php
test -s wp-content/themes/fit-haircare/fit-pages/inc/fit-ingredients-data.php
test -s wp-content/plugins/fit-motohub-connector/includes/cli.php
test -s wp-content/plugins/fit-gutenberg/fit-gutenberg.php
avail_kb="$(df -P / | awk 'NR==2 {print $4}')"
if [ "$avail_kb" -lt 524288 ]; then echo "Less than 512MB free on / — aborting release" >&2; exit 1; fi
find wp-content/themes/fit-haircare wp-content/plugins/fit-commerce wp-content/plugins/fit-motohub-connector wp-content/plugins/fit-gutenberg -name '*.php' -not -path '*/tests/*' -print0 | xargs -0 -n1 "$PHP" -l >/dev/null
b=/var/backups/fitvn/fullrelease-$(date -u +%Y%m%dT%H%M%SZ)
mkdir -m700 "$b"; echo "$b"
exclude_tables="$(wpcli db tables --all-tables | grep '^mqfit_' | paste -sd, - || true)"
if [ -n "$exclude_tables" ]; then
  wpcli db export - --add-drop-table --exclude_tables="$exclude_tables" >"$b/before.sql"
else
  wpcli db export - --add-drop-table >"$b/before.sql"
fi
wpcli theme list --status=active --field=name >"$b/theme"
wpcli plugin list --status=active --field=name >"$b/plugins"
wpcli plugin list --field=name,status,version >"$b/plugins-all.txt"
for part in plugins/fit-commerce plugins/fit-motohub-connector plugins/fit-gutenberg themes/fit-haircare; do
  name="${part##*/}"; dest="$d/wp-content/$part"
  if [ -e "$dest" ]; then cp -a "$dest" "$b/$name"; fi
  rsync -a --delete --exclude="tests/" --chown=svc_fitvn:svc_fitvn "wp-content/$part/" "$dest/"
done
wpcli plugin activate fit-commerce fit-motohub-connector fit-gutenberg
wpcli theme activate fit-haircare
wpcli rewrite flush
wpcli cache flush || true
if [ "$env_type" = staging ]; then
  wpcli eval-file "$PWD/tools/sample-content.php"
fi
wpcli eval 'echo wp_json_encode([get_stylesheet(),get_option("blog_public"),count(wc_get_products(["limit"=>-1]))]);'
echo
echo "RELEASE_OK backup=$b"
