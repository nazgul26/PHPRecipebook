#!/bin/bash

# Build the release archive from committed files only: package.sh <version> <output folder>

set -euo pipefail

version=$1
out=$(realpath "$2")
cd "$(git rev-parse --show-toplevel)"

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
app="$work/phprecipebook"

git archive --prefix=phprecipebook/ HEAD | tar -x -C "$work"
composer install --working-dir="$app" --no-dev --optimize-autoloader --no-interaction --no-progress --no-scripts

# Only needed for development
rm -rf "$app"/{.github,.claude,.gitattributes,.gitignore,CLAUDE.md,phpcs.xml,phpstan.neon,phpunit.xml.dist,tests}

# Local settings, logs and databases must never be published
private=$(cd "$app" && find . -path ./vendor -prune -o -type f \
    \( -name .env -o -name '.env.local' -o -name app_local.php -o -name '*.sqlite' -o -name '*.log' \) -print
    cd "$app" && find tmp logs webroot/files -type f ! -name empty ! -name .gitkeep 2>/dev/null || true)
if [ -n "$private" ]; then
    echo "These files must not be in a release:" >&2
    echo "$private" >&2
    exit 1
fi

archive="$out/phprecipebook$version.tgz"
tar -czf "$archive" --owner=0 --group=0 -C "$work" phprecipebook
echo "Created $archive"
