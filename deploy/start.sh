#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

mkdir -p writable/{cache,logs,session,uploads/private,uploads/catalog}
chown -R www-data:www-data writable

echo "Configuring Apache MPM at runtime..."

a2dismod mpm_event mpm_worker
a2enmod mpm_prefork

apache2ctl configtest
apache2ctl -M | grep mpm

echo "Starting LearnHub Apache server..."

exec apache2-foreground
