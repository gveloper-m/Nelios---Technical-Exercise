#!/bin/sh
set -eu

cd /var/www/html

until [ -f wp-config.php ] && [ -f wp-load.php ]; do
  sleep 3
done

if ! wp core is-installed --allow-root >/dev/null 2>&1; then
  wp core install \
    --url="${WORDPRESS_PUBLIC_URL:-http://localhost:8080}" \
    --title="Nelios Technical Exercise" \
    --admin_user="admin" \
    --admin_password="admin" \
    --admin_email="admin@example.com" \
    --skip-email \
    --allow-root
fi

wp rewrite structure '/%postname%/' --hard --allow-root
wp plugin activate nelios-items --allow-root
wp eval 'if (function_exists("nelios_seed_items")) { nelios_seed_items(); }' --allow-root
wp rewrite flush --hard --allow-root

echo "WordPress is ready."
