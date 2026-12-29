#!/bin/sh

# Create or update the database. Safe to run again: starter data is only added to empty tables.

set -e

cd "$(dirname "$0")/.."

bin/cake migrations migrate
bin/cake seeds run --yes
