# Nhánh 8.4 được vá bảo mật đến hết 2028. Chạy "docker compose build --pull" để lấy bản vá mới nhất.
FROM php:8.4-fpm-trixie

# Các phần khác (mbstring, dom, fileinfo, opcache...) đã có sẵn trong ảnh gốc.
RUN docker-php-ext-install mysqli

WORKDIR /var/www/html
COPY docker/php/local.ini /usr/local/etc/php/conf.d/local.ini
COPY docker/php/local-pool.conf /usr/local/etc/php-fpm.d/zz-local.conf
COPY docker/php/start.sh /usr/local/bin/start-local
CMD ["sh", "/usr/local/bin/start-local"]
