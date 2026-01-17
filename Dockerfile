FROM php:8.2-apache

# Installer les dépendances système et extensions PHP nécessaires
# SQLite est souvent inclus, mais on s'assure d'avoir pdo_sqlite
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Activer le module rewrite d'Apache pour le routing
RUN a2enmod rewrite

# Copier les fichiers de l'application
COPY . /var/www/html/

# Configurer les permissions pour le dossier de données (SQLite)
# Assurez-vous que le dossier data existe, sinon créez-le
RUN mkdir -p /var/www/html/data && \
    chown -R www-data:www-data /var/www/html/data && \
    chmod -R 775 /var/www/html/data

# Copier la configuration de production PHP par défaut
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Définir le ServerName pour éviter les avertissements Apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Le port 80 est exposé par défaut par l'image apache
EXPOSE 80
