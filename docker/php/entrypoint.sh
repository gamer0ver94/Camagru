#!/bin/sh
# Runs every time the PHP container starts.

# Stop at the first error
set -e

# Write the msmtp (email) config using the values from .env
cat > /etc/msmtprc <<EOF
account default
host ${SMTP_HOST}
port ${SMTP_PORT}
from ${MAIL_FROM}
EOF

# PHP runs as the user "www-data": let it read the mail config...
chown www-data /etc/msmtprc

# ...and write the images into the uploads folder
chown -R www-data /var/www/html/public/uploads

# Start php-fpm (the CMD from the Dockerfile)
exec "$@"
