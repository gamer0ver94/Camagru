#!/bin/sh

set -e

cat > /etc/msmtprc <<EOF
account default
host ${SMTP_HOST}
port ${SMTP_PORT}
from ${MAIL_FROM}
EOF

chown www-data /etc/msmtprc

chown -R www-data /var/www/html/public/uploads

exec "$@"
