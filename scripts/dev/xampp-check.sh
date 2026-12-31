#!/bin/bash
# Local check without Docker: WordPress + WooCommerce on XAMPP's MySQL.
#   Dev site:   htdocs/nawl-dev   (database nawl_dev)   http://localhost:8080/
#               served by PHP's built-in server on this Mac's PHP (8.2 or newer), document root htdocs,
#               scripts/dev/router.php as router; XAMPP's Apache runs PHP 8.1, too old.
#   Tests:      database nawl_tests (dropped and rebuilt by the WordPress test suite on every run)
# Needs on the Mac: php 8.2+, composer, wp (WP-CLI), git, and MySQL started in XAMPP.
# Writes everything to .dev-check.log.
cd "$(dirname "$0")/../.." || exit 1
REPO="$(pwd)"
SITE="$(cd .. && pwd)/nawl-dev"
HTDOCS="$(cd .. && pwd)"
URL="http://localhost:8080/nawl-dev"
OLD_URLS="http://localhost/nawl-dev http://localhost:8080"
LOG=.dev-check.log
DB_HOST="127.0.0.1:3306"
MYSQL=/Applications/XAMPP/xamppfiles/bin/mysql
TESTS_DIR="$REPO/.wp-tests"
: > "$LOG"
step() {
  echo "=== $1" | tee -a "$LOG"
  shift
  "$@" >>"$LOG" 2>&1
  code=$?
  echo "=== exit $code" | tee -a "$LOG"
  return $code
}
wpc() { wp --path="$SITE" "$@"; }

step "tools" bash -c 'php -v | head -1; composer --version; wp --version; git --version' || exit 1
step "xampp mysql" "$MYSQL" -h 127.0.0.1 -P 3306 -u root -e "SELECT VERSION()" || {
  echo "Start MySQL in XAMPP (manager-osx, Manage Servers, MySQL Database, Start), then run this again." | tee -a "$LOG"; exit 1; }
step "databases" "$MYSQL" -h 127.0.0.1 -P 3306 -u root -e "CREATE DATABASE IF NOT EXISTS nawl_dev CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE DATABASE IF NOT EXISTS nawl_tests CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" || exit 1

if [ ! -f "$SITE/wp-config.php" ]; then
  step "wordpress download" wp core download --path="$SITE" --skip-content || exit 1
  step "wp-config" wpc config create --dbname=nawl_dev --dbuser=root --dbpass= --dbhost="$DB_HOST" --skip-check \
    --extra-php <<<"define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false ); define( 'WP_ENVIRONMENT_TYPE', 'local' );" || exit 1
  step "wordpress install (admin password is printed below)" wpc core install --url="$URL" --title="Nawl" --admin_user=admin --admin_email=admin@nawl.test --skip-email || exit 1
  step "theme" wpc theme install twentytwentyfive --activate
fi
mkdir -p "$SITE/wp-content/plugins"
[ -e "$SITE/wp-content/plugins/nawl-core" ] || ln -s "$REPO/plugins/nawl-core" "$SITE/wp-content/plugins/nawl-core"
step "woocommerce" wpc plugin install woocommerce --activate
step "nawl-core activate" bash -c "wp --path='$SITE' plugin activate nawl-core; wp --path='$SITE' plugin is-active nawl-core || wp --path='$SITE' plugin activate nawl-core --debug 2>&1 | grep -viE 'password' | tail -40; wp --path='$SITE' plugin is-active nawl-core"

rm -f "$SITE/nawl-diagnose.php"
CURRENT_HOME="$(wpc option get home 2>/dev/null)"
for old in $OLD_URLS; do
  if [ "$CURRENT_HOME" = "$old" ]; then
    step "move site to $URL" wpc search-replace "$old" "$URL" --all-tables --precise
  fi
done
mkdir -p "$SITE/wp-content/themes" "$SITE/wp-content/mu-plugins"
[ -e "$SITE/wp-content/themes/nawl-theme" ] || ln -s "$REPO/themes/nawl-theme" "$SITE/wp-content/themes/nawl-theme"
cp "$REPO/scripts/dev/nawl-dev-locale.php" "$SITE/wp-content/mu-plugins/nawl-dev-locale.php"
step "nawl-theme activate" wpc theme activate nawl-theme
step "arabic language" bash -c "wp --path='$SITE' language core install ar --activate && wp --path='$SITE' language plugin install woocommerce ar"
step "store settings" bash -c "wp --path='$SITE' option update blogname 'نَوْل' && wp --path='$SITE' option update blogdescription 'صنعة البيوت العربية' && wp --path='$SITE' option update woocommerce_currency SAR && wp --path='$SITE' option update woocommerce_currency_pos right_space && wp --path='$SITE' option update woocommerce_default_country SA && wp --path='$SITE' option update woocommerce_coming_soon no && wp --path='$SITE' rewrite structure '/%postname%/' && wp --path='$SITE' rewrite flush"
step "demo content" wpc eval-file "$REPO/scripts/dev/demo-content.php" "$REPO" "$REPO/.dev-accounts.txt"

WP_VERSION="$(wpc core version)"
if [ ! -f "$TESTS_DIR/tests/phpunit/includes/bootstrap.php" ] || [ "$(cat "$TESTS_DIR/.version" 2>/dev/null)" != "$WP_VERSION" ]; then
  rm -rf "$TESTS_DIR"
  step "wordpress test library $WP_VERSION" bash -c "git clone --quiet --depth 1 --branch '$WP_VERSION' --filter=blob:none --sparse https://github.com/WordPress/wordpress-develop.git '$TESTS_DIR' && cd '$TESTS_DIR' && git sparse-checkout set tests/phpunit/includes tests/phpunit/data && echo '$WP_VERSION' > .version" || exit 1
fi
cat > "$TESTS_DIR/tests/phpunit/wp-tests-config.php" <<PHP
<?php
define( 'ABSPATH', '$SITE/' );
define( 'WP_DEFAULT_THEME', 'default' );
define( 'WP_DEBUG', true );
define( 'DB_NAME', 'nawl_tests' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', '$DB_HOST' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
\$table_prefix = 'wptests_';
define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Blog' );
define( 'WP_PHP_BINARY', 'php' );
define( 'WPLANG', '' );
PHP

step "composer install" composer install --no-interaction --no-progress
step "lint" composer lint
step "analyse" composer analyse
step "unit tests" composer test:unit
step "integration tests" env WP_TESTS_DIR="$TESTS_DIR/tests/phpunit" composer test:integration
step "pot" wpc i18n make-pot "$REPO/plugins/nawl-core" "$REPO/plugins/nawl-core/languages/nawl-core.pot" --domain=nawl-core --exclude=tests
step "plugins" wpc plugin list --fields=name,status,version
step "tables" wpc db query "SHOW TABLES LIKE '%nawl%'"
step "db version" wpc option get nawl_db_version
step "roles" wpc role list --fields=role,name
step "vendor caps" wpc cap list nawl_vendor
# Restart the dev server on port 8080 (only a PHP built-in server this script started is stopped).
pkill -f "php -S localhost:8080" 2>/dev/null
sleep 1
nohup php -S localhost:8080 -t "$HTDOCS" "$REPO/scripts/dev/router.php" > "$REPO/.wp-server.log" 2>&1 &
echo $! > "$REPO/.wp-server.pid"
sleep 2
step "dev server $URL/ (stop: kill \$(cat .wp-server.pid))" bash -c "cat '$REPO/.wp-server.pid' 2>/dev/null; curl -s -o /dev/null -w '%{http_code}\n' '$URL/wp-login.php'"
step "uninstall with delete-data on" wpc eval 'update_option("nawl_delete_data_on_uninstall","yes"); Nawl\Core\Install\Installer::uninstall();'
step "tables after uninstall (expect none)" wpc db query "SHOW TABLES LIKE '%nawl%'"
step "deactivate" wpc plugin deactivate nawl-core
step "activate again" bash -c "wp --path='$SITE' plugin activate nawl-core && wp --path='$SITE' plugin is-active nawl-core"
step "tables after reactivation" wpc db query "SHOW TABLES LIKE '%nawl%'"
step "roles after reactivation" wpc role list --fields=role
for path in /join/ / /shop/ /product-category/food/ /cart/ /checkout/ /?nawl_lang=en_US /no-such-page/; do step "page $path" curl -s -o /dev/null -w "%{http_code} %{size_download} bytes\n" "$URL$path"; done
step "debug.log" bash -c "tail -30 '$SITE/wp-content/debug.log' 2>/dev/null || echo 'no debug.log'"
echo "Done. Log: $REPO/$LOG"
