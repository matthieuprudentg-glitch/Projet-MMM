# Projet-AGON

Application web PHP / MySQL (projet PPE — BTS SIO SLAM) conteneurisée avec Docker.

---

## Prérequis

1. Installer et démarrer **Docker Desktop** (inclut Docker et Docker Compose).
2. Créer le fichier **`bdd/api.php`** (ignoré par Git pour ne pas exposer la clé) afin d'activer la recherche de jeux via l'API RAWG :

```php
<?php
$rawg_api_key = 'VOTRE_CLE_API_RAWG';
?>
```

---

## Lancer le projet avec Docker

Depuis la racine du projet, exécuter :

```bash
docker compose up -d --build
```

- Au **premier démarrage**, le conteneur MySQL exécute automatiquement `bdd/script.sql` pour créer la base `PPE`, les 10 tables et les données initiales (offres de crédits et partenaires).
- Le dossier du projet est monté en volume dans Apache (`./:/var/www/html`) : toute modification de fichier PHP/HTML est prise en compte immédiatement sans reconstruire l'image.

---

## Services et ports exposés

Dans Docker Compose, la notation `PORT_HOTE:PORT_CONTENEUR` signifie :
- **Port hôte (à gauche)** : le port sur lequel tu accèdes au service depuis ton PC (`localhost`).
- **Port conteneur (à droite)** : le port standard écouté à l'intérieur du conteneur.

| Service | Conteneur | Mapping des ports | URL / Adresse d'accès | Rôle |
|---|---|---|---|---|
| **web** | `ppe_web` | `8082:80` | http://localhost:8082 | Serveur web **PHP 8.2 + Apache** qui sert le site AGON (port `80` interne redirigé vers `8082` sur la machine hôte pour éviter les conflits avec le port `80`/`8080`). |
| **phpmyadmin** | `ppe_phpmyadmin` | `8083:80` | http://localhost:8083 | Interface web **phpMyAdmin** pour consulter et administrer la base de données `PPE` (port `80` interne redirigé vers `8083` sur l'hôte). |
| **mysql** | `ppe_mysql` | `3308:3306` | `localhost:3308` | Serveur de base de données **MySQL 8.0** (port `3306` interne redirigé vers `3308` sur l'hôte pour éviter les conflits avec un MySQL/XAMPP local sur `3306` ou un autre projet sur `3307`). |

> **Communication interne Docker :** entre eux, les conteneurs `ppe_web` et `ppe_phpmyadmin` se connectent directement à `mysql:3306` via le réseau interne Docker (configuré dans `bdd/bdd.php` via les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

### Identifiants BDD (MySQL & phpMyAdmin)
- **Serveur (hôte interne)** : `mysql` (ou `localhost:3308` depuis un client SQL externe)
- **Base de données** : `PPE`
- **Utilisateur** : `root`
- **Mot de passe** : `root`

---

## Commandes Docker utiles

| Action | Commande |
|---|---|
| Démarrer les conteneurs (sans rebuild) | `docker compose up -d` |
| Reconstruire l'image PHP et redémarrer | `docker compose up -d --build` |
| Arrêter les conteneurs (conserve la BDD) | `docker compose down` |
| **Réinitialiser la BDD** (supprime le volume MySQL et réimporte `bdd/script.sql`) | `docker compose down -v && docker compose up -d` |
| Voir l'état des conteneurs | `docker compose ps` |
| Consulter les logs Apache / PHP | `docker compose logs -f web` |
| Consulter les logs MySQL | `docker compose logs -f mysql` |
