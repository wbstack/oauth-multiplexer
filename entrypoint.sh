#!/bin/sh

set -eu

export MIGRATION_CONNECTION="mysql://$DB_USER:$DB_PASSWORD@$DB_HOST/$DB_NAME"
export MIGRATION_PATH=/var/www/html/sql

vendor/bin/migrate version --no-base || vendor/bin/migrate install --no-base
vendor/bin/migrate update --no-base

exec apache2-foreground
