#!/bin/sh

set -o errexit
set -o nounset

# Run migrations, if requested
if [ "${PHPRB_RUN_MIGRATIONS:-}" = "true" ]; then
    echo "Running migrations" >&2
    # --no-lock: the application files are read-only in the image
    /var/www/html/bin/cake migrations migrate --no-lock
fi

# Run seed if requested. Release 7.0 and older insert the data again
# on every start, so with those it's better to do this manually.
if [ "${PHPRB_INSERT_SEEDS:-}" = "true" ]; then
    echo "Seeding database" >&2
    # Release 7.0 only has the older "migrations seed" command
    if /var/www/html/bin/cake seeds run --help >/dev/null 2>&1; then
        /var/www/html/bin/cake seeds run --yes
    else
        /var/www/html/bin/cake migrations seed
    fi
fi

echo "Starting apache2" >&2
exec apache2ctl -DFOREGROUND
