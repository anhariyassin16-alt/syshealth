# SysHealth

Plateforme web de surveillance et de diagnostic des systèmes informatiques, développée avec Laravel.

## Fonctionnalités
- Authentification
- Gestion des machines
- Collecte du CPU, de la RAM et du disque par un agent (Windows)
- Tableau de bord mis à jour en direct
- Alertes avec diagnostic
- Graphiques d'évolution

## Technologies
Laravel, PHP, SQLite, Bootstrap, JavaScript, Chart.js

## Installation
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
```

Créer un utilisateur avec `php artisan tinker` :
```php
App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'votre-mot-de-passe']);
```

## Lancement
```bash
php artisan serve
php artisan agent   # dans un second terminal, après avoir ajouté une machine
```

## Perspectives
- Surveiller plusieurs machines (un agent et un token par machine)
- Agent compatible Linux
- Notifications par email

## Auteur
Yassin Anhari, filière GRS, EST OUJDA