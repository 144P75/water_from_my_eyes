FROM php:8.2-apache

# ติดตั้ง PHP Extension ที่จำเป็นสำหรับ Laravel และ MySQL
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# ติดตั้ง pdo และ pdo_mysql
RUN docker-php-ext-install pdo pdo_mysql mbstring

# เปิดใช้งาน mod_rewrite ของ Apache (สำคัญมากสำหรับ Routing ใน Laravel)
RUN a2enmod rewrite

# เปลี่ยน Document Root ให้ชี้ไปที่โฟลเดอร์ public ของ Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
