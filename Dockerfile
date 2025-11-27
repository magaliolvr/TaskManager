# Usa PHP com Apache
FROM php:8.2-apache

# Copia todo o projeto para o diretório web do Apache
COPY . /var/www/html/

# Instala dependências do Composer, se houver
RUN apt-get update && apt-get install -y unzip git && \
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && \
    php composer-setup.php --install-dir=/usr/local/bin --filename=composer && \
    php -r "unlink('composer-setup.php');" && \
    cd /var/www/html && composer install || echo "Sem Composer"

# Expõe a porta que o Render vai usar
EXPOSE 10000

# Inicia o Apache
CMD ["apache2-foreground"]
