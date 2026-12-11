# Suivi d'avancement du binôme : niveau 2

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Mpiaro (`aropih1919`, d'après `task_manager.md`) |
| ETU 1 (numéro étudiant du membre 1) | 4285 (à confirmer par le membre) |
| Membre 2 (user git) | Edinah (identifiant Git à confirmer) |
| ETU 2 (numéro étudiant du membre 2) | À renseigner par Edinah |
| Contexte choisi (gargote, papeterie, autre) | Gargote |
| Nom du projet | Gestion de gargote |
| Adresse du dépôt Git | À renseigner (aucune URL dans les fichiers du dépôt) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

## Point d'avancement actualisé — 11 décembre 2026

> État établi à partir du code présent dans le dépôt. Les pourcentages et probabilités sont des estimations du binôme à confirmer ; ils ne remplacent pas une démonstration ni des tests consignés.

| Indicateur | Estimation | Justification |
|---|---:|---|
| Avancement fonctionnel du niveau 2 | **environ 80 %** | Clients, authentification, produits, commandes, filtres/tri, profil, tableaux de bord et gestion admin des utilisateurs ont des routes et des vues. Certains critères de recette et le calcul métier du chiffre d'affaires restent à régler. |
| Probabilité estimée de réussir la démonstration complète sans blocage | **environ 45 %** | Estimation subjective : plusieurs tests par rôle, comparaison des totaux et tests mobiles restent à consigner ; la règle du chiffre d'affaires est à clarifier. |

**Éléments constatés dans le dépôt :** authentification, clients, produits, commandes, recherche/tri/filtres serveur, corbeille, profil, tableaux de bord différenciés et liste/modification de comptes admin sont implémentés. Le stock est vérifié à la commande et décrémenté lorsque la commande passe à `servie` ; il ne baisse donc pas au moment de la création. Le calcul actuel des ventes du tableau de bord est à revoir selon la règle métier.

**Priorités avant la remise :** préciser la règle métier du chiffre d'affaires ; terminer les tests et consigner les résultats ; corriger le README et compléter les identifiants/durée avec le binôme.

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché) — implémentation présente, démonstration complète à faire
- [x] Les rôles et la protection des routes fonctionnent — règles présentes, matrice complète à retester
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation — routes et vues présentes, scénario à rejouer
- [ ] La base SQLite se recrée à partir de `schema.sql` et `seed.sql` — script présent, recréation propre non vérifiée aujourd'hui
- [ ] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | En cours — produits faits en partie, gestion des catégories absente | — |
| 2 | Commandes et lignes de commande | En cours — fonctions principales présentes, démonstration à valider | — |
| 3 | Tri, recherche et filtres | En cours — critères produits et commandes traités côté serveur ; tests de charge non réalisés | — |
| 4 | Formulaires complets | En cours — validations et CSRF présents sur les principaux formulaires, inventaire/tests incomplets | — |
| 5 | Suppression logique et suppression définitive | En cours — suppression logique client/produit ; corbeille et suppression définitive absentes | — |
| 6 | Tableau de bord | En cours — indicateurs et graphiques par rôle présents ; période sélectionnable et comparaison validée manquent | — |
| 7 | Profil et paramètres | En cours — consultation et modification implémentées ; test de champ rôle forgé à faire | — |
| 8 | Navigation et retours à l'utilisateur | En cours — fil d'Ariane, messages et menu mobile présents ; recette navigateur à terminer | — |
| 9 | Design finalisé | En cours — charte, CSS responsive présents ; mesure de contraste et test utilisateur non documentés | — |
| 10 | Jalon final et démonstration | À faire — aucun résultat de démonstration consigné | — |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables catégorie et produit présentes au schéma | [x] | 11/12/2026 | À confirmer par le binôme |
| Liste des produits avec leur catégorie | [x] | 11/12/2026 | À confirmer par le binôme |
| Détail d'un produit | [x] | 11/12/2026 | À confirmer par le binôme |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 11/12/2026 | À confirmer par le binôme |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 11/12/2026 | À retester en session |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables commande et ligne_commande présentes au schéma | [x] | 11/12/2026 | À confirmer par le binôme |
| Création d'une commande avec plusieurs lignes | [x] | 11/12/2026 | À démontrer |
| Prix unitaire copié dans la ligne | [x] | 11/12/2026 | À confirmer par le binôme |
| Total recalculé après modification des lignes | [x] | 11/12/2026 | À démontrer |
| Statuts et changements de statut contrôlés côté serveur | [x] | 11/12/2026 | À tester par rôle |
| Liste et détail d'une commande avec client et lignes | [x] | 11/12/2026 | À démontrer |
| Un utilisateur ne modifie que ses propres commandes | [x] | 11/12/2026 | Règle présente, test à consigner |
| Annulation d'une commande par le gestionnaire | [x] | 11/12/2026 | Règle présente, test à consigner |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [ ] | … | … |
| Recherche textuelle avec délai de déclenchement | [ ] | … | … |
| Filtres (statut, date, catégorie) | [ ] | … | … |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ ] | … | … |
| Message clair quand aucun résultat ne correspond | [ ] | … | … |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [ ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| … | … | … |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | — | ETU 2 — le tableau montre le montant des ventes du jour, pas le nombre de commandes |
| Chiffre d'affaires | [ ] | — | ETU 2 — indicateur présent, calcul à corriger selon la règle métier retenue |
| Commandes en attente | [x] | 11/12/2026 12 h 21 | ETU 2 |
| Choix de la période | [ ] | — | ETU 2 — période fixe dans le code |
| Graphique d'évolution adapté à la donnée | [x] | 11/12/2026 12 h 21 | ETU 2 |
| Totaux identiques à ceux des listes | [ ] | — | ETU 2 — comparaison non vérifiée ; définition du chiffre d'affaires à corriger |

**Type de graphique choisi et justification :** graphique à barres des ventes payées sur sept jours ; il rend les variations journalières et les jours sans vente visibles d'un coup d'œil.

**Requête SQL actuelle du tableau de bord (à revoir selon la règle de chiffre d'affaires) :**

```sql
SELECT COUNT(*) AS commandes_total,
       SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) AS commandes_en_cours,
       SUM(CASE WHEN statut = 'servie' THEN 1 ELSE 0 END) AS commandes_servies,
       COALESCE(SUM(CASE WHEN statut = 'payee'
                         AND date(commande_le) = date('now','localtime')
                         THEN total ELSE 0 END), 0) AS ventes_jour,
       COALESCE(SUM(CASE WHEN statut = 'payee'
                         AND strftime('%Y-%m', commande_le) = strftime('%Y-%m','now','localtime')
                         THEN total ELSE 0 END), 0) AS ventes_mois
FROM commande;
```

---

## Étape 7 : Profil et paramètres

- [ ] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [ ] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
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

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
