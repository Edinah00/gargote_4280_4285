# Gestion de gargote

Application web de gestion d'une gargote, réalisée dans le cadre du projet de développement d'application à ITUniversity. Le projet vise à gérer les clients, les produits, les commandes et les utilisateurs.

## Membres

- **Edinah** — dépôt Git et intégration
- **Mpiaro** (ETU 4285) — coordination du travail

## Prérequis

- PHP 7 ou version ultérieure, avec l'extension `pdo_sqlite` activée
- Composer

Vérifier l'installation avec `php -v`, `php -m` (la liste doit contenir `pdo_sqlite`) et `composer -V`.

## Installation prévue

Depuis la racine du projet :

```sh
composer install
php database/init.php
```

Le script `database/init.php` crée la base SQLite `database/app.db`. Le dossier `database/` doit être accessible en écriture. Pour démarrer le serveur PHP intégré :

```sh
php -S localhost:8000 -t public
```

Puis ouvrir <http://localhost:8000/>.
