FROM nginx:alpine

WORKDIR /app

# Nginx vhost
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Copy Yii2 web root (must contain index.php)
COPY web/ /app/web/

