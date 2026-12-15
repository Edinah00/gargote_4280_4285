# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | aropih1919 |
| ETU 1 (numéro étudiant du membre 1) | ETU004285 |
| Membre 2 (nom, prénom) | Edinah00 |
| ETU 2 (numéro étudiant du membre 2) | ETU004280 |
| Contexte choisi (gargote, papeterie, autre) | gargotte |
| Nom du projet | gargote_4280_4285 |
| Adresse du dépôt Git | https://github.com/Edinah00/gargote_4280_4285 |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [ ] Les tests de sécurité de la partie 1 sont réussis (comportement relu dans le code, rejeu manuel à finaliser)

**Points de la partie 1 encore fragiles à corriger avant de continuer :** rejouer à la main les tests de jeton expiré, jeton déjà utilisé et limite de demandes ; l'envoi des e-mails reste simulé (`var/outbox/`).

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 2026-12-11 |
| 2 | Alertes du tableau de bord | Terminé | 2026-12-11 |
| 3 | Préférences de l'utilisateur | Terminé | 2026-12-11 |
| 4 | Gestion de la perte de connexion | En cours (test réseau  à consigner) | … |
| 5 | Contrôle qualité final | En cours | … |
| 6 | Jalon final du niveau 3 et démonstration | En cours | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `supprime_le` est rempli) : `/clients/supprimes`, `/produits/supprimes` | [x] | 2026-12-11 | ETU 1 (commit `d57f2dd`), relu par ETU 2 |
| Restauration d'un élément | [x] | 2026-12-11 | ETU 4285 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 2026-12-11 | ETU 4285 |
| Restauration et suppression définitive écrites dans le journal | [x] | 2026-12-11 | ETU 4285 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 2026-12-11 | Les deux |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Restaurer un client ou un produit ne restaure que cet élément. Sa suppression logique n'a pas supprimé ses commandes ni leurs lignes, qui sont donc restées liées et n'ont rien à restaurer. La suppression définitive est refusée tant que des enregistrements liés existent (clés étrangères `ON DELETE RESTRICT`), pour ne jamais créer de références orphelines.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non, pas pour l'instant. Une purge automatique supprimerait en silence des données liées à l'historique des ventes, de façon irréversible. La suppression définitive reste une action manuelle de l'administrateur, tracée dans le journal. Une durée de conservation pourra être décidée plus tard avec le propriétaire de la gargote.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 2026-12-11 | ETU 4280 |
| Alerte de commandes en retard | [x] | 2026-12-11 | ETU 4280 |
| Alertes affichées avec un texte et une icône, pas la couleur seule (⚠ et ⏱) | [x] | 2026-12-11 | ETU 4280 |
| Lien de chaque alerte vers la liste filtrée correspondante (`/produits?stock_bas=1`, `/commandes?en_retard=1`) | [x] | 2026-12-11 | Les deux |
| Calcul des alertes réalisé côté base de données | [x] | 2026-12-11 | ETU 4280 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : valeur fixe de 5 unités, stockée dans la table `parametre_application` (clé `seuil_stock_bas`), donc modifiable sans changer le code. Seuls les produits non supprimés et disponibles sont comptés.
- Critère d'une commande en retard : commande au statut `en_cours` depuis plus de 30 minutes.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT id, nom, stock FROM produit
WHERE supprime_le IS NULL AND disponible = 1
  AND stock <= CAST((SELECT valeur FROM parametre_application WHERE cle = 'seuil_stock_bas') AS INTEGER);
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences `preference_utilisateur` ajoutée au schéma | [x] | 2026-12-11 | ETU 4280 |
| Choix de la langue (français et malagasy pour les libellés principaux de navigation) | [x] | 2026-12-11 | ETU 4280 |
| Activation et désactivation des notifications | [x] | 2026-12-11 | ETU 4280 |
| Préférences enregistrées côté serveur | [x] | 2026-12-11 | ETU 4280 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 2026-12-11 | ETU 4280 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Un tableau de correspondance dans la fonction `tr('clé')` de `app/helpers.php` (clés comme `nav.clients`), avec une version française et une version malagasy. Simple pour un projet de cette taille, avec repli sur la clé si une traduction manque. Limite connue : seuls les libellés principaux de navigation sont traduits, pas tout le contenu. La langue est chargée dans la session à la connexion depuis la base, ce qui la rend indépendante du navigateur.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 2026-12-11 | ETU 4285 |
| Saisie du formulaire conservée après l'échec | [x] | 2026-12-11 | ETU 4285 |
| Bouton pour réessayer | [x] | 2026-12-11 | ETU 1 |
| Détection de l'état en ligne ou hors ligne (`navigator.onLine`, événements `online` et `offline`) | [x] | 2026-12-11 | ETU 4285 |
| Aucun doublon créé lorsque l'utilisateur réessaie (jeton d'idempotence) | [x] | 2026-12-11 | ETU 4285|

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Méthode prévue : dans les outils du navigateur (onglet Réseau, mode « Hors connexion »), remplir le formulaire de création d'un client, envoyer, vérifier le message et la saisie conservée, rétablir le réseau, cliquer sur « Réessayer », puis vérifier dans la liste qu'un seul client a été créé. Comportement relu dans `public/js/app.js` : message « Aucune connexion. Vos saisies sont conservées… » et bouton « Réessayer ». Résultat du rejeu manuel : …

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Si la requête atteint le serveur mais que la réponse se perd, l'utilisateur ne sait pas que l'enregistrement existe et réessaie. Le serveur reçoit alors deux fois la même création. Chaque formulaire embarque un jeton aléatoire à usage unique ; `Idempotence::reserver()` le range dans `requete_idempotente` (`INSERT OR IGNORE`) et refuse la création si le jeton a déjà été vu.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git (aucun identifiant SMTP, e-mails simulés dans `var/outbox/` ignoré par Git ; seuls des comptes de démonstration sont dans le `README`)
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences) : règles centralisées dans `Autorisation::regles()`, rejeu manuel avec les trois rôles à faire
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur (`schema.sql` puis `seed.sql`)
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** traduction malagasy limitée aux libellés de navigation ; e-mails simulés (pas de SMTP réel) ; stock décrémenté au passage à `servie` et non à la création ; contrastes de couleurs non mesurés ; pas de test automatisé ; parcours téléphone et test par une personne extérieure non encore réalisés.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible (9 commits thématiques poussés : backend par Mpiaro, vues et documentation par Edinah)
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses (`docs/note-recherche-niveau3.md`)

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

(Cases à cocher après le déroulé réel de la démonstration.)

**Adresse du dernier commit : https://github.com/Edinah00/gargote_4280_4285/commit/e5120dff308fea4d4a99b296a16a8b4e9a9c375b (dernier commit de la partie 2 : vues d'historique, alertes et restauration)**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Claude | Corbeille, restauration et suppression définitive réservée à l'administrateur | Relecture, contrôle des clés étrangères | Règle « restaurer uniquement l'élément » |
| 2 | Claude | Alertes calculées en SQL avec seuil en base et liens filtrés | Relecture des requêtes | Seuil placé dans `parametre_application` |
| 3 | Claude | Préférences de langue et de notifications côté serveur | Relecture de `PreferencesController` | Deux langues : français et malagasy |
| 4 | Claude | Message hors ligne, bouton « Réessayer », jeton anti-doublon | Relecture de `app.js` et `Idempotence.php` | Jeton à usage unique par formulaire |
| Git | Claude | Explication du refus de `git push` sur `dev2` | `git fetch`, `git log origin/dev2` | Choix de la branche à pousser |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

`navigator.onLine` donne l'impression de prouver l'accès au serveur, alors qu'il indique seulement que l'appareil est connecté à un réseau. Le code ne s'y fie donc pas seul : la réponse réelle de `fetch()` décide si l'envoi a réussi. À compléter avec un exemple vécu par le binôme : …

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

L'idempotence : répéter la même requête plusieurs fois doit avoir le même effet que l'envoyer une seule fois. Un jeton unique par formulaire permet au serveur de reconnaître un renvoi et de l'ignorer.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| Lundi 07 dec| 4h | Travail en binôme sur le socle du projet : organisation, base de données, authentification . | Terminer les tâches restantes de la partie 1, vérifier l’application depuis une nouvelle installation et compléter le README. | Conflit dans github |
| Mardi 08 dec| 3h | Gestion des clients et test de securité | Verifier Avancement.md et les README | Aucun blocage signalé. |
| Mercredi 11 dec| 30min | Travail en binôme sur Verification de l'avancement  | | Aucun blocage signalé. |
| 2026-12-11 | 2h | Commandes, anti-double envoi, tableau de bord, profil, sécurité du compte, journal, historique | Rejeu des tests, push final | Branche distante `dev2` en avance |
| 2026-12-11 | 6h | Corbeille, alertes, préférences, gestion hors ligne, anti-doublon, README, note de recherche | Rejeu de la démonstration, parcours téléphone, push final | Branche distante `dev2` en avance, fichiers du niveau 3 non encore commités |
| 2026-12-11 | … | Réorganisation des modifications en 9 commits thématiques (backend `9715de3`, `703dc6a`, `d22d97c`, `d57f2dd`, `7dd21df` ; vues et documentation `9976207`, `a3a9052`, `e5120df`, `8bd335b`) et push | Rejeu de la démonstration, parcours téléphone | Aucun blocage signalé. |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) aropih1919 | Suppression logique et définitive des clients et produits, restauration, jeton à usage unique et idempotence, gestion de la perte de connexion |
| Membre 2 (ETU 2) Edinah00 | Tableau de bord et alertes, profil et préférences, droits par route, vues, intégration Git |

Les commits backend sont attribués à Mpiaro (identité déjà présente dans l'historique Git, correspondant au membre 1, aropih1919) et les commits de vues et de documentation à Edinah (membre 2, Edinah00).

---

## Bilan final du projet

**Points réussis :** application de gestion complète (clients, produits, commandes), sécurité du compte (jetons hachés, vérification d'e-mail), journal et historique, corbeille, alertes en SQL, préférences par utilisateur, protection contre les doublons.

**Difficultés principales du projet :** conflits Git entre branches, cohérence entre le schéma, le seed et la base existante, branche distante divergente, gestion du temps.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** les droits se contrôlent côté serveur, route par route ; une requête POST peut être rejouée et doit être protégée (CSRF, jeton d'idempotence) ; les requêtes préparées protègent l'accès à la base ; la logique d'alerte se calcule en SQL.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** au niveau 1, usage surtout pour obtenir du code ; au niveau 3, usage pour comparer des choix de conception, relire et justifier, avec vérification dans le code avant de l'accepter. À ajuster par le binôme : …

**Points à reprendre avec l'enseignant :** étendre la traduction à tout le contenu, passer à un envoi d'e-mail réel, définir une durée de conservation de la corbeille.