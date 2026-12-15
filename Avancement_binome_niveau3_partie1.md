# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | aropih1919 |
| ETU 1 (numéro étudiant du membre 1) | ETU004285 |
| Membre 2 (user git) | Edinah00 |
| ETU 2 (numéro étudiant du membre 2) | ETU004280 |
| Contexte choisi (gargote, papeterie, autre) | gargotte |
| Nom du projet | gargote_4280_4285 |
| Adresse du dépôt Git | https://github.com/Edinah00/gargote_4280_4285 |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`supprime_le`, équivalent de `deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** le stock est décrémenté au passage à `servie` et non à la création de la commande ; le calcul des ventes du tableau de bord (commandes `payee` uniquement) est à revalider avec la règle métier.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 2026-12-11 |
| 2 | Vérification de l'adresse e-mail | Terminé | 2026-12-11 |
| 3 | Journal des actions sensibles | Terminé | 2026-12-11 |
| 4 | Historique des changements de statut des commandes | Terminé | 2026-12-11 |
| 5 | Tests de sécurité de la partie 1 | En cours (comportement relu dans le code, rejeu manuel à finaliser) | … |
| 6 | Jalon de la partie 1 | Terminé | 2026-12-11 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation (`/mot-de-passe-oublie`) | [x] | 2026-12-11 | ETU 4280 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 2026-12-11 | ETU 4285 |
| Lien de réinitialisation envoyé (envoi simulé dans `var/outbox/`) | [x] | 2026-12-11 | ETU 4285 |
| Page de saisie du nouveau mot de passe (`/reinitialiser/{jeton}`) | [x] | 2026-12-11 | ETU 4280 |
| Jeton à usage unique, invalidé après emploi | [x] | 2026-12-11 | ETU 4285 |
| Message identique que le compte existe ou non | [x] | 2026-12-11 | ETU 4285 |
| Limite du nombre de demandes par adresse ou par période (3 par heure) | [x] | 2026-12-11 | ETU 4285 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 60 minutes. Assez long pour ouvrir l'e-mail et saisir un mot de passe, assez court pour limiter l'usage d'un lien volé ou oublié dans une boîte.
- Jeton stocké en clair ou haché, avec la raison : haché (SHA-256 dans `jeton_reinitialisation.jeton_hash`). Le jeton brut n'existe que dans le lien envoyé ; si la base fuit, les liens ne sont pas utilisables.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : simulé. `EmailSimule` écrit le lien dans `var/outbox/` (dossier ignoré par Git), ce qui évite tout identifiant de messagerie dans le dépôt.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Un lien de réinitialisation donne le droit de changer le mot de passe sans le connaître. S'il restait valable indéfiniment, quiconque le retrouve (historique, e-mail transféré, boîte partagée) pourrait prendre le compte plus tard. L'expiration limite la fenêtre d'attaque, et l'usage unique garantit qu'un lien déjà utilisé ne sert plus (la mise à jour `utilise_le` n'aboutit que si le jeton n'est ni utilisé ni expiré).

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (`email_verifie_le`, `email_en_attente`) | [x] | 2026-12-11 | ETU 4285 |
| Lien de vérification envoyé à l'inscription | [x] | 2026-12-11 | ETU 4285 |
| Renvoi possible du lien (limité à 3 demandes récentes) | [x] | 2026-12-11 | ETU 4285 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 2026-12-11 | ETU 4285 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 2026-12-11 | ETU 4285 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 2026-12-11 | ETU 4285 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Tant que l'adresse n'est pas vérifiée, le compte ne peut accéder qu'à `/email-verification` (avec renvoi du lien) et à `/deconnexion` ; toute autre route redirige vers l'écran de vérification (contrôle centralisé dans `Autorisation::verifier()`, côté serveur). Justification : une adresse non confirmée ne prouve pas que la personne contrôle la boîte, donc elle ne doit pas pouvoir agir sur les données ni récupérer son compte par e-mail. Le lien de vérification expire après 24 h. Lors d'un changement d'adresse, la nouvelle est stockée dans `email_en_attente` et ne remplace `email` qu'à la confirmation.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` (`audit_log`) ajoutée au schéma | [x] | 2026-12-11 | ETU 4285 |
| Connexions échouées enregistrées | [x] | 2026-12-11 | ETU 4285 |
| Suppressions (logiques et définitives) enregistrées | [x] | 2026-12-11 | ETU 4285 |
| Changements de rôle enregistrés | [x] | 2026-12-11 | ETU 4285 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 2026-12-11 | ETU 4280 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 2026-12-11 | ETU 4280 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 2026-12-11 | ETU 4285 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `connexion_echouee` | Détecter des tentatives de devinette de mot de passe |
| `connexion_reussie` | Savoir qui s'est connecté et quand |
| `mot_de_passe_reinitialise` | Opération qui donne accès à un compte |
| `email_verifie` | Preuve de validation d'une adresse |
| `email_changement_demande`, `email_changement_demande_admin` | Changement d'un identifiant de récupération du compte |
| `profil_modifie`, `profil_et_mot_de_passe_modifies` | Modification de données de compte |
| `role_modifie` (ancien et nouveau rôle) | Changement de droits, action la plus sensible |
| `client_supprime_logiquement`, `produit_supprime_logiquement` | Retrouver qui a retiré une donnée |
| `client_supprime_definitivement`, `produit_supprime_definitivement` | Action irréversible |
| `client_restaure`, `produit_restaure` | Retour d'une donnée supprimée |
| `statut_commande_modifie` (ancien et nouveau statut) | Lien avec l'argent encaissé ou annulé |

Les détails sont enregistrés en JSON (identifiants et valeurs de statut ou de rôle) ; aucun mot de passe ni jeton n'est transmis à `JournalActions::enregistrer()`.

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique `commande_historique` (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 2026-12-11 | ETU 4285 |
| Enregistrement automatique à chaque changement de statut | [x] | 2026-12-11 | ETU 4285 |
| Affichage chronologique dans le détail d'une commande | [x] | 2026-12-11 | ETU 4280 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 2026-12-11 | ETU 4285 |

**Transitions autorisées :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| `en_cours` | `servie` | Utilisateur (propriétaire de la commande) ou Gestionnaire |
| `en_cours` | `annulee` | Gestionnaire |
| `servie` | `payee`, `annulee` | Gestionnaire |
| `payee`, `annulee` | aucune (états finaux) | Personne |

L'administrateur n'a pas le droit de changer un statut de commande. Le contrôle est fait par `Autorisation::verifierDroitTransitionCommande()` et par `CommandeController::changerStatut()`.

---

## Étape 5 : Tests de sécurité de la partie 1

> Les résultats ci-dessous décrivent le comportement relu dans le code. Ils doivent être rejoués à la main lors de la démonstration avant d'être présentés comme « testés ».

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Refusé : redirection vers `/mot-de-passe-oublie` avec « Ce lien est invalide ou a expiré » (`expire_le > maintenant` exigé) |
| Jeton de réinitialisation déjà utilisé | Refusé | Refusé : `utilise_le` renseigné après le premier emploi, la mise à jour conditionnelle n'aboutit plus |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Même message flash dans les deux cas |
| Plusieurs demandes rapprochées | Limite appliquée | À partir de la 4e demande en 1 h pour une même adresse, aucun jeton n'est créé (`limite_reinitialisation`) |
| Accès au journal avec un compte non administrateur | Refus (403) | Route `/journal` et `/admin/journal` réservées au rôle administrateur dans `Autorisation` |
| Changement de statut non autorisé par un utilisateur | Refus | Refusé : l'utilisateur ne peut demander que `servie`, sur ses propres commandes `en_cours` |

**Autres tests réalisés :** base recréée de zéro à partir de `schema.sql` puis `seed.sql` sans erreur (4 utilisateurs, 16 produits, 7 clients, 9 commandes, journal vide). Accès aux routes avec compte non vérifié redirigé vers `/email-verification` (relu dans `Autorisation::verifier()`). Rejeu manuel dans le navigateur : …

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible (modifications réparties en commits thématiques, backend puis vues et documentation)
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : https://github.com/Edinah00/gargote_4280_4285/commit/d57f2dd0cf12f18f5e1dad74167d4f3badc47596 (dernier commit de la partie 1 : historique des commandes et restauration)**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Claude | Mise en place du flux mot de passe oublié (jeton haché, expiration, usage unique, limite) | Relecture du code, lecture de la fiche OWASP citée dans la note de recherche | Durée de 60 min et limite de 3 demandes par heure |
| 2 | Claude | Vérification d'e-mail et changement d'adresse avec `email_en_attente` | Relecture de `Autorisation::verifier()` | Routes autorisées avant vérification limitées à 3 |
| 3 et 4 | Claude | Table `audit_log`, écran `/admin/journal`, table `commande_historique` | Relecture, base recréée depuis les scripts | Liste des actions et détails JSON sans secret |
| Git | Claude | Explication du refus de `git push` (branche `dev2` distante divergente) | Lecture de `git fetch` et `git log origin/dev2` | Choix de la branche à pousser |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Le suivi initial généré à partir d'un état ancien du dépôt annonçait ces fonctions comme « à faire » alors que le code existe maintenant ; la comparaison avec le contenu réel du dépôt (routes, tables du `schema.sql`) a permis de le détecter et de le corriger. À compléter avec un exemple vécu par le binôme : …

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| Lundi 07 dec| 4h | Travail en binôme sur le socle du projet : organisation, base de données, authentification . | Terminer les tâches restantes de la partie 1, vérifier l’application depuis une nouvelle installation et compléter le README. | Conflit dans github |
| Mardi 08 dec| 3h | Gestion des clients et test de securité | Verifier Avancement.md et les README | Aucun blocage signalé. |
| Mercredi 11 dec| 30min | Travail en binôme sur Verification de l'avancement  | T| Aucun blocage signalé. |
| 2026-12-11 | 2h | Commandes, anti-double envoi, tableau de bord, profil, sécurité du compte, journal, historique | Rejeu des tests, push final | Branche distante `dev2` en avance |
| 2026-12-11 | … | Réorganisation des modifications en 9 commits thématiques (backend `9715de3`, `703dc6a`, `d22d97c`, `d57f2dd`, `7dd21df` ; vues et documentation `9976207`, `a3a9052`, `e5120df`, `8bd335b`) et push | Rejeu manuel des tests et de la démonstration | Aucun blocage signalé. |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) aropih1919 | Authentification, commandes et transitions de statut, produits, jeton à usage unique contre le double envoi, suppression logique et définitive des clients et produits |
| Membre 2 (ETU 2) Edinah00 | Dépôt et intégration, droits par route, profil et gestion des comptes, tableau de bord, vues, maquettes |

Les fonctions de sécurité du compte et le journal ont été intégrés et relus à deux.

Les commits backend sont attribués à Mpiaro (identité déjà présente dans l'historique Git, correspondant au membre 1, aropih1919) et les commits de vues et de documentation à Edinah (membre 2, Edinah00).

---

## Bilan de la partie 1

**Points réussis :** les trois fonctions de la partie 1 sont présentes (jeton haché à usage unique, vérification de l'e-mail avec accès limité, journal et historique des statuts) et reposent sur des contrôles côté serveur.

**Difficultés principales :** conflits Git entre branches, cohérence entre `schema.sql`, `seed.sql` et la base existante (script `migrate_niveau3.php`), et refus de poussée sur une branche distante divergente.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** un secret (jeton) ne se stocke pas en clair, il se compare par son empreinte ; il doit être limité dans le temps et à un seul usage ; et un message d'erreur ne doit pas révéler si un compte existe.

**Points à reprendre avec l'enseignant :** valider le choix d'envoi simulé des e-mails, et le rejeu des tests de sécurité en démonstration.
