# Répartition des tâches : Mpiaro et Edinah

**Projet :** application de gestion pour une gargote (clients, produits, commandes)
**Date :** lundi 7 décembre 2026
**Cadre :** ITUniversity, cahier des charges « application de gestion », travail en binôme

| Membre | Rôle de coordination |
|---|---|
| **Mpiaro** (Membre 1, aropih1919, ETU 4285) | Gère la **distribution des tâches** : ce document, le suivi d'avancement, les points de contrôle |
| **Edinah** (Membre 2) | Gère le **dépôt GitHub** : création, accès, `.gitignore`, fusion des branches |

**Légende :** **A** = auteur (réalise la tâche) · **R** = relecteur (relit, teste, sait l'expliquer) · **2** = à deux

---

## 1. Principes de fonctionnement

1. **Auteur et relecteur.** Chaque tâche a un auteur et un relecteur. Le cahier des charges impose que *chacun sache présenter l'ensemble* : la relecture sert à cela, pas seulement à trouver des erreurs.
2. **Un fichier, un propriétaire.** Deux personnes qui modifient le même fichier en même temps créent des conflits Git. Les fichiers partagés (`schema.sql`, fichier des routes) ne se modifient que via une branche relue.
3. **Décisions à deux.** Rôles et droits, modèle de données et charte graphique se décident ensemble, parce que tout le reste en dépend.
4. **Ordre des dépendances.** `schema.sql` avant `seed.sql`, la base avant les écrans, la connexion avant la protection par rôle. Hors de ces contraintes, tout se fait en parallèle.
5. **Statuts honnêtes.** Dans `Avancement.md`, ce qui n'est pas fini reste `En cours` ou `À faire`.

---

## 2. Phase 1 : Niveau 1 (socle, obligatoire)

### Étape 1 : Organisation du binôme

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Créer le dépôt GitHub, inviter l'autre membre | R | **A** |
| `.gitignore` (au minimum `vendor/`) | R | **A** |
| Règles de travail (branches, commits) | **A** | R |
| `README` initial | R | **A** |
| Choix du contexte (gargote) et du nom du projet | 2 | 2 |

**Détails et commentaires**
- **Dépôt (Edinah)** : créer le dépôt, ajouter Mpiaro comme collaborateur (droits d'écriture), vérifier qu'il peut cloner et pousser. Protéger la branche principale si possible, afin qu'aucune fusion ne se fasse sans relecture.
- **`.gitignore` (Edinah)** : ignorer `vendor/` (dépendances Composer, regénérées par `composer install`). Ajouter aussi les fichiers de l'éditeur et, à la fin, le fichier de base SQLite généré, puisqu'il doit être créé par script et non versionné.
- **Règles de travail (Mpiaro)** : branches `feature/nom-court`, fusion après relecture par l'autre membre, commits au format « type: action » (`feat: liste des clients`, `fix: validation du formulaire`, `docs: readme`). Écrire ces règles en 10 lignes maximum, dans le `README`.
- **`README` initial (Edinah)** : nom du projet, contexte, membres, prérequis (PHP, Composer, `pdo_sqlite`), commandes d'installation prévues.
- **Critère de fin** : les deux membres ont cloné le dépôt et chacun a poussé un premier commit.

### Étape 2 : Environnement

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Installer PHP et Composer sur sa machine | **A** (sa machine) | **A** (sa machine) |
| Vérifier `pdo_sqlite` avec `php -m` | **A** | **A** |
| Comparer les versions, consigner les difficultés | 2 | 2 |

**Détails et commentaires**
- Chacun note la version de PHP (`php -v`) et de Composer (`composer -V`) dans `Avancement.md`.
- Si `pdo_sqlite` manque, activer l'extension dans `php.ini` (retirer le `;` devant `extension=pdo_sqlite`), puis relancer `php -m`.
- Des versions différentes de PHP sont une source classique de bugs « chez moi ça marche ». Noter l'écart et fixer une version minimale dans le `README`.
- **Critère de fin** : `php -m` affiche `pdo_sqlite` sur les deux machines.

### Étape 3 : Premier « Hello » avec Flight

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Installer FlightPHP avec Composer, première route | **A** | R |
| Choisir minimal ou squelette | 2 | 2 |
| Rôle de chaque dossier, 3 lignes sur le chemin d'une requête | R | **A** |

**Détails et commentaires**
- **Installation (Mpiaro)** : `composer require flightphp/core`, un `index.php` avec une route `/` qui affiche un texte, lancement avec le serveur intégré de PHP.
- **Choix minimal ou squelette** : le squelette impose une organisation (dossiers pour les contrôleurs, les vues) utile pour un projet à plusieurs ; le minimal est plus léger mais laisse tout à structurer. À justifier dans `Avancement.md` (le cahier exige de justifier chaque choix technique). Barrer la mention inutile.
- **Explication de la requête (Edinah)** : en 3 lignes, décrire navigateur → serveur → route correspondante → code exécuté → réponse. Mpiaro doit pouvoir la redire à l'oral.
- **Critère de fin** : la route répond dans le navigateur et le rôle de chaque dossier est expliqué.

### Étape 4 : Cahier des charges et note de recherche (partie rôles)

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Lecture complète du cahier des charges | 2 | 2 |
| Tableau des droits par rôle | 2 | 2 |

**Détails et commentaires**
- Le tableau croise les actions (voir la liste des clients, créer, modifier, supprimer, gérer les comptes, voir le tableau de bord…) avec les quatre rôles : Visiteur, Utilisateur, Gestionnaire, Administrateur.
- Principe à justifier : donner à chaque rôle le **minimum nécessaire**. Un visiteur ne voit que l'inscription et la connexion ; l'Utilisateur saisit les commandes ; le Gestionnaire pilote l'activité ; l'Administrateur gère les comptes et les droits.
- Ce tableau sert ensuite de référence pour l'étape 7 et pour le test de sécurité. À décider avant d'écrire du code.
- Signaler dans le tableau les points laissés ouverts (consigne du cahier des charges).

### Étape 5 : Modèle de données et base SQLite

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Attributs, types, clés, contraintes, suppression logique ou non | 2 | 2 |
| Schéma du modèle dessiné | R | **A** |
| `schema.sql` | R | **A** |
| `seed.sql` (données de démonstration) | **A** | R |
| Script de création de la base | **A** | R |
| Connexion PDO | **A** | R |

**Détails et commentaires**
- **Entités** : User, Customer, Category, Product, Order, OrderLine (AuditLog seulement au niveau 3).
- **Relations à respecter** : un client passe plusieurs commandes ; une commande contient plusieurs lignes ; chaque ligne concerne un produit ; un produit appartient à une catégorie.
- **Contraintes à prévoir** : clés primaires, clés étrangères, `UNIQUE` sur l'e-mail de l'utilisateur, `NOT NULL` sur les champs essentiels, prix et quantités positifs (`CHECK`), mot de passe stocké haché (jamais en clair).
- **Décision à prendre à deux** : suppression logique (colonne `deleted_at`, donnée conservée) ou définitive. Un client lié à des commandes ne doit pas disparaître en laissant des commandes orphelines : justifier le choix.
- **Ordre imposé** : Edinah livre `schema.sql` en premier ; Mpiaro écrit `seed.sql` dessus. Mpiaro peut commencer la connexion PDO pendant ce temps.
- **Script de création** : un seul script qui supprime l'ancienne base, exécute `schema.sql` puis `seed.sql`, pour que la base soit recréable à zéro par n'importe qui.
- **PDO** : mode d'erreur en exceptions, requêtes préparées partout (protection contre l'injection SQL), clés étrangères activées (`PRAGMA foreign_keys = ON`, désactivées par défaut en SQLite).
- **Critère de fin** : la base se crée depuis zéro avec le script et la connexion PDO renvoie des données.

### Étape 6 : Première entité de bout en bout (clients)

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Liste | **A** | R |
| Pagination | **A** | R |
| Détail | **A** | R |
| Page 404 pour un identifiant inexistant | **A** | R |
| Formulaire de création avec validation côté serveur | R | **A** |
| Modification | R | **A** |
| Suppression avec confirmation | R | **A** |

**Détails et commentaires**
- **Liste et pagination (Mpiaro)** : pagination **côté serveur** avec `LIMIT` et `OFFSET`, afin de ne pas charger tous les clients ; afficher le nombre total de pages.
- **Détail et 404 (Mpiaro)** : si l'identifiant n'existe pas, renvoyer une vraie page 404 (code HTTP 404), pas une page blanche ni une erreur technique. Prévoir aussi une page 404 générale pour les adresses inconnues.
- **Formulaire (Edinah)** : valider **côté serveur** (champs obligatoires, format de l'e-mail, longueurs), car la validation côté navigateur se contourne. Réafficher le formulaire avec les valeurs saisies et un message par champ en erreur. Éviter le double envoi (rediriger après un POST réussi).
- **Suppression (Edinah)** : étape de confirmation avant l'action, envoyée en POST (jamais en GET). Appliquer la décision de l'étape 5 sur les commandes liées.
- **Choix techniques à justifier** : organisation du code (une classe ou un fichier par entité), gestion des erreurs, validation. Relecture croisée obligatoire.

### Étape 7 : Authentification et rôles

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Inscription | **A** | R |
| Connexion avec mot de passe haché | **A** | R |
| Déconnexion | **A** | R |
| Protection des pages selon le rôle | R | **A** |
| Contrôle des droits sur chaque route | R | **A** |
| Test de sécurité | 2 | 2 |

**Détails et commentaires**
- **Mot de passe** : `password_hash()` à l'inscription, `password_verify()` à la connexion. Ne jamais stocker ni afficher un mot de passe en clair. Citer une source fiable dans la note de recherche (par exemple la documentation PHP ou l'OWASP).
- **Session** : stocker en session l'identifiant et le rôle de l'utilisateur, régénérer l'identifiant de session à la connexion (`session_regenerate_id`), détruire la session à la déconnexion.
- **Message de connexion** : ne pas dire si c'est l'e-mail ou le mot de passe qui est faux.
- **Autorisation (Edinah)** : vérifier les droits **côté serveur, sur chaque route**, à partir du tableau de l'étape 4. Cacher un bouton dans le menu ne protège rien. Une fonction unique de contrôle réutilisée par toutes les routes évite les oublis.
- **Rôle à l'inscription** : un nouvel inscrit reçoit le rôle le plus faible ; seul l'Administrateur peut modifier les rôles.
- **Test de sécurité (à deux)** : changer l'identifiant dans l'adresse, ouvrir une page réservée sans être connecté, ouvrir une page d'un autre rôle, tenter une action interdite. Noter le résultat dans `Avancement.md`.

### Étape 8 : Maquettes et retours visuels

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Messages de succès et d'erreur | **A** | R |
| Indicateur de chargement ou retour après une action | **A** | R |
| Croquis ou maquettes des écrans principaux | R | **A** |
| État « liste vide » | R | **A** |
| Couleurs, polices, composants | 2 | 2 |

**Détails et commentaires**
- **Messages** : un message de succès après chaque action (création, modification, suppression) et un message d'erreur compréhensible, **sans détail technique** (pas de trace SQL ni de chemin de fichier).
- **Maquettes** : écrans de connexion, liste des clients, fiche client, formulaire, tableau de bord. Un croquis à la main photographié suffit, à ajouter au dépôt.
- **États à prévoir par écran** : normal, vide, chargement, erreur, succès.
- **Décisions de design à deux** : palette limitée, une ou deux polices, composants réutilisables (bouton, champ, tableau, message). Appuyer toute valeur chiffrée (contraste minimal, taille de zone tactile) sur une source citée, par exemple les recommandations WCAG.

### Étape 9 : Jalon de fin de séance

| Tâche | Mpiaro | Edinah |
|---|---|---|
| Vérifier que la base est créée par script et que la liste s'affiche depuis la base | **A** | R |
| `README` final (installation et lancement) | R | **A** |
| Historique de commits lisible, adresse du dernier commit | R | **A** |

**Détails et commentaires**
- **Test à froid** : cloner le dépôt dans un dossier neuf, suivre uniquement le `README`, lancer le script de base et l'application. Si une étape échoue, le `README` est incomplet.
- **Historique** : messages au format convenu, pas de commit « test » ou « modif ».
- **Critère de fin** : liste des clients affichée depuis la base, dépôt propre, adresse du dernier commit notée dans `Avancement.md`.

---

## 3. Phase 2 : Niveau 2 (complet)

À commencer seulement quand la phase 1 est entièrement fusionnée.

| Module | Mpiaro | Edinah |
|---|---|---|
| Produits et catégories | Back-end : CRUD, contraintes | Vues : liste, tri, recherche, filtres |
| Commandes et lignes | Logique métier : création, lignes, total, protection contre le double envoi | Vues : formulaire de commande, détail avec données liées |
| Tableau de bord | Requêtes des indicateurs | Graphique et mise en page |
| Profil et paramètres | Changement de mot de passe avec vérification supplémentaire | Modification du profil |

**Détails et commentaires**
- **Tri, recherche, filtres** : réalisés en SQL (`ORDER BY`, `LIKE`, `WHERE`) avec une liste blanche des colonnes autorisées pour le tri, jamais en concaténant la saisie dans la requête.
- **Commandes** : créer la commande et ses lignes dans une **transaction** (tout ou rien) ; calculer le total côté serveur à partir des prix en base, pas à partir de ce que renvoie le navigateur ; copier le prix du produit dans la ligne, pour que l'historique ne change pas si le prix évolue.
- **Problème N+1** : sur la fiche d'une commande, charger les lignes et les produits avec une jointure plutôt qu'une requête par ligne.
- **Double envoi** : redirection après POST ou jeton à usage unique dans le formulaire.
- **Tableau de bord** : choisir des indicateurs utiles à une gargote (chiffre d'affaires du jour, nombre de commandes, produits les plus vendus) et un graphique adapté à la donnée (courbe pour une évolution dans le temps, barres pour une comparaison). Justifier ces choix.
- **Profil** : le changement de mot de passe exige l'ancien mot de passe ; c'est la « vérification supplémentaire » demandée.
- Chaque module est relu par l'autre membre avant fusion.

---

## 4. Phase 3 : Niveau 3 (optionnel)

À viser seulement si les phases 1 et 2 sont terminées et fusionnées.

| Fonction | Mpiaro | Edinah |
|---|---|---|
| Mot de passe oublié par e-mail | Génération du jeton, envoi | Écrans |
| Corbeille et historique | Suppression logique, restauration | Vues |
| `AuditLog` (journal des actions) | Table et écriture des logs | Page de consultation |

**Détails et commentaires**
- **Mot de passe oublié** : jeton aléatoire, à usage unique, avec date d'expiration ; ne jamais envoyer le mot de passe lui-même ; message identique que l'e-mail existe ou non.
- **Corbeille** : s'appuie sur la suppression logique décidée à l'étape 5 ; prévoir la restauration et la suppression définitive réservée à l'Administrateur.
- **AuditLog** : qui, quoi, quand (connexions, créations, suppressions) ; consultation réservée à l'Administrateur.

---

## 5. Livrables et note de recherche

### Pistes de recherche, section 4 du cahier (19 pistes)

| Besoin | Pistes | Responsable | Relecteur |
|---|---|---|---|
| Authentification | Stockage sécurisé du mot de passe ; session ou jeton | Mpiaro | Edinah |
| Autorisation | Authentification et autorisation ; où vérifier les droits | Mpiaro | Edinah |
| Navigation | Qu'est-ce qu'une route ; adresse inexistante | Mpiaro | Edinah |
| Formulaire | Où valider ; éviter le double envoi | Mpiaro | Edinah |
| Suppression | Logique ou définitive ; devenir des données liées | Mpiaro | Edinah |
| Liste | Pagination côté client ou serveur ; trier et filtrer sans tout charger | Edinah | Mpiaro |
| Détail | Problème N+1 ; identifiant inexistant | Edinah | Mpiaro |
| Tableau de bord | Indicateurs pour ce métier ; choix du graphique | Edinah | Mpiaro |
| Profil et paramètres | Modifications nécessitant une vérification supplémentaire | Edinah | Mpiaro |
| Retour utilisateur | États à prévoir ; présenter une erreur sans détail technique | Edinah | Mpiaro |

*Note :* le cahier compte 19 questions réparties sur ces 10 besoins (certaines en contiennent deux). Mpiaro traite les besoins sécurité et logique, Edinah les besoins données et affichage.

### Pistes de design, section 6 du cahier (8 pistes)

| Piste | Responsable | Relecteur |
|---|---|---|
| Couleur et accessibilité (contraste minimal, zone tactile) | Mpiaro | Edinah |
| Composants cohérents (design system) | Mpiaro | Edinah |
| Retour visuel et états | Mpiaro | Edinah |
| Prototyper et tester | Mpiaro | Edinah |
| Comprendre l'utilisateur (persona, parcours) | Edinah | Mpiaro |
| Structurer l'information (menu, tri par cartes) | Edinah | Mpiaro |
| Identité visuelle (charte graphique) | Edinah | Mpiaro |
| Mise en forme (grille, espacement, typographie) | Edinah | Mpiaro |

### Règles de rédaction de la note
- Chaque réponse fait **3 à 5 lignes**, avec **au moins une source fiable** (documentation officielle, OWASP, MDN, WCAG).
- Chaque choix technique est justifié (outil, méthode, bibliothèque).
- Toute valeur chiffrée est appuyée sur une source citée.
- Les points ouverts ou non résolus sont signalés clairement.
- Rédiger chaque piste **juste avant** la fonctionnalité concernée.

### Autres livrables

| Livrable | Mpiaro | Edinah |
|---|---|---|
| Dépôt Git avec `README` | Relecture | Responsable |
| Script SQL du schéma et jeu de données | `seed.sql`, script de création | `schema.sql` |
| Maquettes de l'interface | Relecture | Responsable |
| Application fonctionnelle | Back-end des clients, authentification | Formulaires, contrôle des droits |
| Note de recherche | 10 besoins sécurité et logique, 4 pistes design | 9 pistes données et affichage, 4 pistes design |
| `Avancement.md` | Vue d'ensemble, étapes 1 à 4, répartition, journal (séances impaires) | Étapes 5 à 9, journal (séances paires), bilan |

### Démonstration

Scénario du cahier : s'inscrire, créer un client et une commande, filtrer une liste, tenter une action interdite, supprimer avec confirmation, consulter le tableau de bord. **Chacun présente la moitié de l'autre** : Mpiaro présente le travail d'Edinah et inversement.

---

## 6. Rituels et garde-fous

1. **Point de 10 minutes** au début de chaque séance, animé par Mpiaro : fait, reste à faire, blocages.
2. **Point de contrôle** à la fin de chaque phase. On n'entame la suivante que si la précédente est fusionnée.
3. **Fusion** : Edinah, gestionnaire du dépôt, fusionne les branches après relecture par l'autre membre.
4. **Rééquilibrage** : si l'un finit avant l'autre, il prend la relecture et la recherche en retard de l'autre.
5. **Mise à jour de `Avancement.md`** à la fin de chaque séance, avec des statuts honnêtes.
6. **Vérification finale** : chacun refait le scénario de démonstration complet sur sa machine.

---

## 7. Couverture du cahier des charges

| Exigence | Où elle est traitée |
|---|---|
| 4 rôles et tableau des droits | Étape 4 |
| 6 entités, clés, contraintes, schéma | Étape 5 |
| Authentification, autorisation | Étape 7 |
| Navigation et page introuvable | Étapes 3 et 6 |
| Liste, détail, formulaire, suppression | Étape 6, puis phase 2 |
| Tableau de bord, profil | Phase 2 |
| Retour utilisateur, états | Étape 8 |
| Design d'interface (8 pistes) | Étape 8 et note de recherche |
| Mot de passe oublié, corbeille, journal | Phase 3 |
| 5 livrables et démonstration | Section 5 |

## 8. Points ouverts

- Durée et dates de séances : la séance du jour dure 1h30 ; les séances suivantes ne sont pas planifiées.
- Nom du projet, nom complet et numéro étudiant d'Edinah, adresse du dépôt : à compléter dans `Avancement.md`.
- Choix minimal ou squelette, suppression logique ou définitive : à décider et à justifier par le binôme.