#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

mkdir -p writable/{cache,logs,session,uploads/private,uploads/catalog}
chown -R www-data:www-data writable

exec apache2-foreground
