#!/bin/sh
set -eu

repo_root=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
plugin_dir="$repo_root/wp-content/plugins/fit-commerce"

php "$plugin_dir/tests/test-catalog-seed.php"
php "$plugin_dir/tests/test-stock-reconciliation.php"
php "$plugin_dir/tests/test-commerce-regressions.php"

find "$plugin_dir" -type f -name '*.php' -exec php -l {} \;
