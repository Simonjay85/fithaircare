#!/usr/bin/env bash
# Run only by the release operator after uploading the candidate bundle.
set -euo pipefail
WP=/var/backups/fitvn/initial/wp
d=/www/wwwroot/fithaircare.vn
env_type="$("$WP" eval 'echo wp_get_environment_type();')"
case "$env_type" in staging|production) ;; *) echo "Unexpected environment: $env_type" >&2; exit 1;; esac
test "$("$WP" eval 'echo home_url();')" = https://fithaircare.vn
test -f "$d/wp-content/mu-plugins/fit-preview.php"
sha256sum -c manifest --quiet
test -s wp-content/themes/fit-haircare/assets/css/theme.css
test -s wp-content/themes/fit-haircare/assets/js/theme.js
test -s wp-content/plugins/fit-motohub-connector/includes/cli.php
find wp-content -type f -name '*.php' -print0|xargs -0 -n1 /www/server/php/85/bin/php -l >/dev/null
b=/var/backups/fitvn/candidate-$(date -u +%Y%m%dT%H%M%SZ)
mkdir -m700 "$b";echo "$b"
"$WP" db export - --add-drop-table --exclude_tables="$("$WP" db tables --all-tables |grep '^mqfit_' |paste -sd, -)" >"$b/before.sql"
"$WP" theme list --status=active --field=name >"$b/theme"
"$WP" plugin list --status=active --field=name >"$b/plugins"
for part in plugins/fit-commerce plugins/fit-motohub-connector themes/fit-haircare; do
 name="${part##*/}";dest="$d/wp-content/$part"
 if [ -e "$dest" ];then cp -a "$dest" "$b/$name";fi
 rsync -a --chown=svc_fitvn:svc_fitvn "wp-content/$part/" "$dest/"
done
"$WP" plugin activate fit-commerce fit-motohub-connector
"$WP" theme activate fit-haircare
"$WP" rewrite flush
"$WP" eval-file "$PWD/tools/sample-content.php"
"$WP" eval 'echo wp_json_encode([get_stylesheet(),get_option("blog_public"),count(wc_get_products(["limit"=>-1]))]);'
