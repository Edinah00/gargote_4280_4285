# Suivi d'avancement du binôme : niveau 2

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Mpiaro (`aropih1919`, selon `task_manager.md`) |
| ETU 1 (numéro étudiant du membre 1) | 4285 (à confirmer par le membre) |
| Membre 2 (user git) | Edinah (identifiant Git à confirmer) |
| ETU 2 (numéro étudiant du membre 2) | À renseigner par Edinah |
| Contexte choisi (gargote, papeterie, autre) | Gargote |
| Nom du projet | Gestion de gargote |
| Adresse du dépôt Git | À renseigner : aucune URL n'est indiquée dans les fichiers du projet |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

### Synthèse actualisée — 11 décembre 2026

**Avancement estimé du niveau 2 : environ 75 %.** Les parcours clients, authentification, produits, commandes, profil et tableaux de bord par rôle ont des éléments backend et des vues. La gestion des comptes admin vient d'être ajoutée. Les filtres produits affichés ne sont pas encore appliqués côté serveur ; la gestion CRUD des catégories, les vérifications complètes, et plusieurs éléments de recette restent à faire. Ce pourcentage est une estimation de couverture fonctionnelle du dépôt, pas une note ni une mesure statistique.

**Probabilité estimée de réussir le scénario complet de démonstration sans blocage : environ 45 %.** C'est une estimation subjective fondée sur les parcours encore non testés et les fonctions manquantes ; aucun scénario complet n'est consigné comme réussi.

**À faire en priorité :** implémenter réellement recherche/tri/filtres produits, exécuter et consigner les parcours par rôle, comparer les indicateurs du tableau de bord aux listes, et actualiser le README (il mentionne encore un `database/init.php` absent). Les durées de travail ne figurent pas dans le dépôt et restent à renseigner par les membres ; aucune heure n'est inventée ici.

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion implémentées (mots de passe hachés) ; démonstration à refaire
- [x] Rôles et règles de protection des routes présents ; matrice à tester en session
- [x] Clients : liste, détail, création, modification et suppression logique avec confirmation ; scénario à refaire
- [ ] La base SQLite se recrée à partir de `schema.sql` et `seed.sql` — script présent, recréation propre non vérifiée dans cette séance
- [ ] Le `README` permet de lancer le projet — commande présente, mais référence erronée à `database/init.php`

**Points du niveau 1 encore fragiles :** documenter et rejouer le test de création de base depuis zéro ; corriger le README ; effectuer les tests d'accès avec un compte de chaque rôle.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | En cours — produits présents, écrans CRUD de catégories absents | À confirmer |
| 2 | Commandes et lignes de commande | En cours — création, détail, modification et statuts implémentés ; recette à consigner | À confirmer |
| 3 | Tri, recherche et filtres | À faire — contrôleur produits ignore ces critères | — |
| 4 | Formulaires complets | En cours — validation serveur et CSRF sur les parcours principaux ; inventaire/test incomplet | À confirmer |
| 5 | Suppression logique et suppression définitive | En cours — suppression logique client ; corbeille et suppression définitive absentes | À confirmer |
| 6 | Tableau de bord | En cours — tableaux gestionnaire/admin et graphiques présents ; comparaison des totaux à vérifier | — |
| 7 | Profil et paramètres | En cours — consultation et modification profil implémentées ; tests à faire | — |
| 8 | Navigation et retours à l'utilisateur | En cours — messages, liens et menu mobile présents ; retours navigateur à vérifier | — |
| 9 | Design finalisé | En cours — charte et responsive documentés ; test extérieur manquant | À confirmer |
| 10 | Jalon final et démonstration | À faire — scénario complet et note de recherche non consignés | — |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `categorie` et `produit` ajoutées au schéma | [x] | 11/12/2026 (présentes) | Binôme — attribution à confirmer |
| Liste paginée des produits avec leur catégorie | [x] | 11/12/2026 (présente) | Binôme — attribution à confirmer |
| Détail d'un produit | [x] | 11/12/2026 (présent) | Binôme — attribution à confirmer |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 11/12/2026 (présentes) | Binôme — attribution à confirmer |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 11/12/2026 (règles présentes) | Test d'accès à consigner |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Les produits référencent une catégorie par clé étrangère `categorie_id`, qui empêche de référencer une catégorie inexistante. Le prix et le stock sont des entiers en Ariary et ont une contrainte `CHECK` contre les valeurs négatives ; les validations du formulaire vérifient également ces règles côté serveur. La gestion des catégories elle-même reste à développer.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `commande` et `ligne_commande` ajoutées au schéma | [x] | 11/12/2026 (présentes) | Binôme — attribution à confirmer |
| Création d'une commande avec plusieurs lignes | [x] | 11/12/2026 (implémentée) | Démonstration à consigner |
| Prix unitaire copié dans la ligne (`prix_unitaire`) | [x] | 11/12/2026 (implémenté) | Binôme — attribution à confirmer |
| Total de la commande recalculé après modification des lignes | [x] | 11/12/2026 (implémenté) | Test à consigner |
| Statuts et changements de statut validés côté serveur | [x] | 11/12/2026 (implémentés) | Test par rôle à consigner |
| Liste et détail d'une commande avec le client et les lignes | [x] | 11/12/2026 (implémentés) | Démonstration à consigner |
| Un utilisateur ne modifie que ses propres commandes | [x] | 11/12/2026 (contrôle présent) | Test d'accès à consigner |
| Annulation d'une commande par le gestionnaire | [x] | 11/12/2026 (contrôle présent) | Test d'accès à consigner |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le serveur calcule le total en additionnant, pour chaque ligne, la quantité multipliée par le prix unitaire enregistré dans cette ligne. Ce prix est copié au moment de la commande pour conserver le montant historique même si le prix du produit change ensuite. La modification des quantités recalcule et enregistre le total dans la même transaction.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Le contrôle de propriété compare l'identifiant de l'utilisateur connecté à `utilisateur_id` de la commande et refuse l'accès à une commande d'un autre utilisateur. Le contrôle est présent dans `CommandeController`, mais aucun résultat de test manuel avec deux comptes n'est consigné ; test à réaliser et noter.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [ ] | — | Non implémenté sur la liste des produits |
| Recherche textuelle avec délai de déclenchement | [ ] | — | Champ affiché mais non traité côté serveur |
| Filtres (statut, date, catégorie) | [ ] | — | Paramètres présents visuellement ; contrôleur/repository ne les applique pas |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ ] | — | La vue sait générer des paramètres de pagination, pas de vrais filtres |
| Message clair quand aucun résultat ne correspond | [x] | 11/12/2026 (vue présente) | États vides présents ; parcours filtré non disponible |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Pour les produits, le formulaire envoie les paramètres GET à `/produits`, mais le contrôleur actuel ne les lit pas et le dépôt ne construit pas de requête filtrée : le filtrage n'est donc pas encore opérationnel. La pagination serveur, elle, utilise `LIMIT` et `OFFSET`. La recherche avec délai et le tri sont à faire.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** non réalisé / non consigné.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné — formulaires principaux
- [x] Saisie conservée après une erreur — client, produit, commande, profil et compte admin
- [x] Protection contre le double envoi — redirection après succès et désactivation du bouton à l'envoi
- [x] Validation côté serveur — présente pour les formulaires principaux
- [x] Règles de validation des formulaires principaux listées ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Client | Nom requis (100 caractères max), e-mail valide, téléphone au format prévu et non dupliqué | Erreurs sous les champs ; saisie réaffichée |
| Produit | Nom, prix entier positif ou nul, stock entier positif ou nul, catégorie existante, disponibilité 0/1 | Erreurs sous les champs ; saisie réaffichée |
| Commande | Client existant, produit existant/disponible, quantité entière 0–99, stock suffisant, au moins une ligne | Erreurs par champ/ligne et message général |
| Inscription | Nom 2–50 caractères, e-mail valide et unique, mot de passe 8 caractères minimum et limite bcrypt, confirmation identique | Erreurs près des champs ; message de doublon |
| Profil | Nom 2–50 caractères, e-mail valide et unique ; changement de mot de passe exige l'ancien et une confirmation | Erreurs sous les champs ; mots de passe jamais réaffichés |
| Modification d'utilisateur (administrateur) | Nom 2–50 caractères, e-mail valide/unique, rôle existant ; protection du dernier admin | Erreurs près des champs |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées — le schéma utilise `supprime_le` pour client/produit
- [x] La suppression normale remplit `supprime_le` au lieu d'effacer la ligne — client
- [x] Les listes principales ignorent les clients et produits supprimés logiquement
- [ ] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées documentée ci-dessous

**Règle choisie pour les données liées et justification :**

La suppression normale d'un client renseigne `supprime_le` ; l'enregistrement reste en base et n'apparaît plus dans la liste. Le schéma prévoit aussi `supprime_le` pour les produits et leurs listes l'excluent, mais aucune action de suppression de produit n'est raccordée actuellement. Il n'existe pas d'écran corbeille/restauration ni de suppression définitive. Les clés étrangères bloquent la suppression physique d'un client ou produit encore référencé par une commande/ligne ; une commande référence toujours son client même si celui-ci est supprimé logiquement.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Nombre de commandes du jour | [ ] | — | Pas d'indicateur dédié actuellement |
| Chiffre d'affaires | [x] | 11/12/2026 | Sommes des commandes payées : jour et mois côté gestionnaire, cumul côté administrateur |
| Commandes en attente | [x] | 11/12/2026 | Commandes `en_cours` et `servie` distinguées pour le gestionnaire |
| Choix de la période | [ ] | — | Périodes fixes ; sélection libre non disponible |
| Graphique d'évolution adapté à la donnée | [x] | 11/12/2026 | Diagramme en barres des ventes payées sur 7 jours |
| Totaux identiques à ceux des listes | [ ] | — | Comparaison manuelle avec les listes non consignée |

**Type de graphique choisi et justification :** barres sur sept jours, car elles permettent de comparer les ventes quotidiennes ; les nombres restent aussi présentés en texte.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT
  COUNT(*) AS commandes_total,
  SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) AS commandes_en_cours,
  SUM(CASE WHEN statut = 'servie' THEN 1 ELSE 0 END) AS commandes_servies,
  COALESCE(SUM(CASE WHEN statut = 'payee'
    AND date(commande_le) = date('now','localtime') THEN total ELSE 0 END), 0) AS ventes_jour,
  COALESCE(SUM(CASE WHEN statut = 'payee'
    AND strftime('%Y-%m', commande_le) = strftime('%Y-%m','now','localtime')
    THEN total ELSE 0 END), 0) AS ventes_mois
FROM commande;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie et vérification de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil — contrôleur n'enregistre que nom, e-mail et mot de passe
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** le code ignore les champs supplémentaires comme `role`, car seuls le nom, l'e-mail et les champs de mot de passe sont lus et mis à jour. Le test manuel d'envoi d'un champ `role` forgé n'a pas encore été réalisé ; case correspondante laissée décochée.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [x] Messages de succès/erreur après les principales actions — couverture complète à vérifier
- [x] Indicateur de chargement : bouton désactivé et libellé « Envoi en cours… » par `app.js`
- [x] États « liste vide » présents sur les principales listes
- [ ] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte et de rôles accessibles, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** aucun résultat de parcours complet n'est consigné. La vérification reste à faire. En développement, certaines erreurs serveur peuvent encore afficher des détails techniques ; ne pas considérer la gestion globale des erreurs comme terminée.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (calcul WCAG de luminance relative : texte principal 13,74:1 ; texte blanc sur bouton principal 5,02:1 ; message succès 8,02:1 ; message erreur 8,76:1)
- [ ] Affichage sur téléphone — capture profil à 423 × 784 px disponible ; nouveau menu compact et parcours de commande restent à vérifier sur mobile
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

Le parcours avec une personne extérieure au binôme n'a pas encore été réalisé ; aucun retour utilisateur ne peut donc être rapporté. La charte présente le logo typographique « Gargote. », le brun `#B45309` comme couleur principale, des accents vert/rouge pour les retours de succès/erreur, et une palette claire. Les composants communs utilisent au plus trois variantes de bouton (principal, secondaire, danger) et des styles partagés pour les champs et tableaux. Les ratios ci-dessus ont été calculés à partir des couleurs CSS du projet selon la formule de contraste WCAG ; ils concernent les paires indiquées, pas chaque élément de toutes les pages. La capture fournie montre la page profil dans l'émulation mobile à 423 × 784 px. Un menu mobile repliable vient d'être ajouté ; son affichage et le parcours complet de commande restent à vérifier après actualisation.

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration) — la référence à `database/init.php` est obsolète
- [x] `schema.sql` et `seed.sql` présents et décrivant le schéma/jeu de démonstration courant
- [x] Maquettes et charte présentes dans le dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** à renseigner (aucun lien de commit fourni dans la session).

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Niveau 2 — synthèse et code | ChatGPT / Codex | Revue de l'avancement, tableaux de bord par rôle, profil, gestion admin des comptes et menu mobile | Vérifications PHP `-l`, `git diff --check`; requêtes tableau de bord exécutées sur SQLite lors de leur mise en place ; parcours navigateur complet non fait | Adaptations apportées au schéma existant et aux rôles du projet ; tests manuels encore à réaliser par le binôme |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une méthode de renvoi de requête depuis l'onglet Réseau des outils du navigateur a été proposée pour tester qu'un champ `role` est ignoré ; elle n'était pas facile à trouver dans l'interface utilisée. Le test a donc été laissé décoché au lieu d'être présenté comme réussi.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Les autorisations et les champs acceptés sont deux contrôles distincts : une route peut être réservée à un rôle, et le contrôleur doit tout de même limiter précisément les champs qu'il enregistre. Les requêtes préparées séparent les valeurs reçues du texte SQL.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Durée non relevée — à compléter par le binôme | Vérification des parcours du dépôt ; implémentation/liaison du tableau de bord, profil, gestion des comptes admin et menu mobile ; mise à jour du suivi | Filtres/tri/recherche produits, test des rôles et du profil, recette mobile complète, README, démonstration du parcours commande | Durée réelle et attribution individuelle des dernières modifications à confirmer |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Selon le plan de tâches : coordination, authentification et travaux backend clients ; contribution précise à confirmer par Mpiaro |
| Membre 2 (ETU 2) | Selon le plan de tâches : intégration Git, schéma/données et vues/formulaires ; numéro étudiant et contribution précise à confirmer par Edinah |

---

## Bilan du binôme

**Points réussis :** les entités principales clients, produits et commandes sont reliées à SQLite ; authentification, règles de rôles, profil, gestion des comptes par l'administrateur et tableaux de bord sont présents dans le code.

**Difficultés principales du projet :** garder base, schéma et code alignés (notamment la colonne de stock), raccorder tous les liens aux routes, et terminer les filtres et la recette par rôle.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** le navigateur appelle une route HTTP ; le contrôleur valide les données reçues avant d'appeler le dépôt ; le dépôt exécute des requêtes préparées sur SQLite ; la session et les rôles limitent les actions.

**Points à reprendre avec l'enseignant :** périmètre exact des catégories et filtres attendus, règles de suppression définitive/corbeille, attentes sur la preuve des tests et la note de recherche.
