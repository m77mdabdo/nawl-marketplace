#!/bin/bash
# Week 1 check on a developer machine: starts wp-env, installs PHP tools in the
# container, runs lint, analysis and tests, and checks schema, roles and uninstall
# on the development site. Writes everything to .dev-check.log.
cd "$(dirname "$0")/../.." || exit 1
LOG=.dev-check.log
: > "$LOG"
step() {
  echo "=== $1" | tee -a "$LOG"
  shift
  "$@" >>"$LOG" 2>&1
  code=$?
  echo "=== exit $code" | tee -a "$LOG"
  return $code
}
cli() { npx wp-env run cli --env-cwd=wp-content/nawl-repo "$@"; }

step "docker" docker info --format '{{.ServerVersion}}' || { echo "Start Docker Desktop, then run this again." | tee -a "$LOG"; exit 1; }
step "npm ci" npm ci --no-audit --no-fund || exit 1
step "wp-env start" npx wp-env start || exit 1
step "composer install" npm run composer -- install --no-interaction --no-progress
step "lint" npm run lint:php
step "analyse" npm run analyse:php
step "unit tests" npm run composer -- test:unit
step "integration tests" npm run composer -- test:integration
step "pot" npm run pot
step "plugins" cli wp plugin list --fields=name,status,version
step "tables" cli wp db query "SHOW TABLES LIKE '%nawl%'"
step "db version" cli wp option get nawl_db_version
step "roles" cli wp role list --fields=role,name
step "vendor caps" cli wp cap list nawl_vendor
step "home page" curl -s -o /dev/null -w "%{http_code}\n" http://localhost:8888/
step "uninstall with delete-data on" cli wp eval 'update_option("nawl_delete_data_on_uninstall","yes"); Nawl\Core\Install\Installer::uninstall();'
step "tables after uninstall (expect none)" cli wp db query "SHOW TABLES LIKE '%nawl%'"
step "reactivate" cli wp plugin deactivate nawl-core
step "reactivate 2" cli wp plugin activate nawl-core
step "tables after reactivation" cli wp db query "SHOW TABLES LIKE '%nawl%'"
step "roles after reactivation" cli wp role list --fields=role
echo "Done. Log: $(pwd)/$LOG"
