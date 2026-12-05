# Image de base officielle PHP 8.2 avec serveur web Apache intégré
FROM php:8.2-apache

# Installation des extensions PHP nécessaires pour communiquer avec MySQL (PDO et mysqli)
# et activation du module Apache mod_rewrite (réécriture d'URL)
RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite

# Configuration PHP personnalisée :
# - fuseau horaire synchronisé avec Paris (cohérence des dates de tournois avec MySQL)
# - taille maximale autorisée pour l'envoi de fichiers (logos partenaires)
RUN { \
        echo "date.timezone=Europe/Paris"; \
        echo "upload_max_filesize=10M"; \
        echo "post_max_size=12M"; \
    } > /usr/local/etc/php/conf.d/custom.ini

# Répertoire racine servi par Apache
WORKDIR /var/www/html

# Copie des fichiers du projet dans l'image (utile hors volume de développement)
COPY . /var/www/html

# Création du dossier d'upload des logos partenaires et attribution des droits à Apache (www-data)
RUN mkdir -p /var/www/html/assets/img/partenaires \
    && chown -R www-data:www-data /var/www/html/assets/img/partenaires

# Port HTTP exposé par le conteneur Apache
EXPOSE 80
