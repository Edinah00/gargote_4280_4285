# Gestion de gargote

Application web de gestion d'une gargote, réalisée dans le cadre du projet de développement d'application à ITUniversity. Le projet gère les clients, les produits, les commandes, les comptes et les indicateurs d'activité.

## Membres

- **Edinah** — dépôt Git et intégration
- **Mpiaro** (ETU 4285) — coordination du travail

## Prérequis

- PHP 7.4 ou version ultérieure, avec `pdo_sqlite` et `mbstring` activées
- Composer
- `sqlite3` en ligne de commande

Vérifier l'installation avec `php -v`, `php -m` (la liste doit contenir `pdo_sqlite`) et `composer -V`.

## Installation prévue

Depuis la racine du projet :

```sh
composer install
./script_creation.sh
```

La création ci-dessus reconstruit la base de démonstration `database/gargote.db` depuis `schema.sql` et `seed.sql` : elle efface les données de cette base. Pour conserver une base existante, appliquer plutôt la migration additive :

```sh
php database/migrate_niveau3.php
```

Pour une ancienne base sans champ de vérification, la migration marque les comptes présents comme vérifiés afin de ne pas les bloquer. Les nouvelles inscriptions doivent confirmer leur adresse.

Le script `database/init.php` crée la base SQLite `database/app.db`. Le dossier `database/` doit être accessible en écriture. Pour démarrer le serveur PHP intégré :

```sh
php -S localhost:8001 -t public
```

Puis ouvrir <http://localhost:8001/>.

Pour un autre hôte ou port, définir `GARGOTE_BASE_URL` avec l'URL publique avant de lancer PHP, par exemple `GARGOTE_BASE_URL=http://localhost:8001`.

## Comptes de démonstration

Ces comptes sont pré-vérifiés et réservés à la base locale :

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@gargote.mg` | `Admin123!` |
| Gestionnaire | `gest@gargote.mg` | `Gest123!` |
| Utilisateur | `rivo@gargote.mg` | `User123!` |

## E-mails simulés

Les demandes de récupération, les inscriptions et les changements d’adresse écrivent les liens dans `var/outbox/`. Ouvrir le fichier le plus récent et suivre le lien dans le navigateur. Aucun serveur SMTP ni identifiant de messagerie n’est requis. Le dossier est exclu de Git ; ne pas publier son contenu puisqu’il contient des liens à usage unique.

## Règles de la corbeille et des alertes

- Restaurer un client ou un produit ne restaure que cet élément. Ses commandes et lignes n’ont pas été supprimées avec lui et restent liées.
- Aucun vidage automatique n’est activé. La suppression définitive est manuelle et réservée à l’administrateur ; les enregistrements liés empêchent une suppression qui créerait des références orphelines.
- Le seuil de stock bas est `5`, défini dans `parametre_application`. Une commande `en_cours` est signalée en retard après 30 minutes.
- Les préférences de langue disponibles sont français et malagasy. Les libellés principaux de navigation sont traduits ; tout le contenu n’est pas encore traduit.

## Recette de démonstration à réaliser

1. Créer un compte, ouvrir le lien de vérification dans `var/outbox/`, puis vérifier que les routes sont accessibles.
2. Demander une réinitialisation, suivre le lien, puis essayer de le réutiliser et vérifier son expiration après une heure.
3. Changer l’adresse depuis le profil et vérifier que l’ancienne reste utilisée avant confirmation.
4. Changer le statut d’une commande, puis consulter sa chronologie ; tenter une transition avec un rôle qui n’y a pas droit.
5. Supprimer logiquement un client ou un produit, le restaurer, puis ouvrir le journal administrateur.
6. Vérifier les liens d’alerte de stock et de retard de commande, changer la langue et la préférence de notification.
7. Dans les outils réseau du navigateur, couper le réseau pendant un envoi, vérifier le message et réessayer sans créer de doublon.
8. Refaire le parcours sur téléphone et faire tester « prendre une commande » par une personne extérieure au binôme.

La recette de démonstration, la mesure des contrastes et le test par une personne extérieure sont des vérifications humaines à consigner après réalisation. Le code seul ne prouve pas qu’elles ont été faites.

Une note de recherche avec les choix et les sources est disponible dans [`docs/note-recherche-niveau3.md`](docs/note-recherche-niveau3.md).
