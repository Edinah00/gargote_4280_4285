# Note de recherche — niveau 3, parties 1 et 2

## 1. Authentification et récupération du compte

Les mots de passe sont enregistrés avec `password_hash()` et comparés par `password_verify()` ; le hash, l’algorithme et le sel restent gérés par PHP. Les identifiants de récupération sont générés aléatoirement, leur empreinte SHA-256 est enregistrée, et le secret brut ne reste que dans l’e-mail simulé. [Manuel PHP sur les mots de passe](https://www.php.net/manual/en/book.password.php)

Un lien de récupération expire après 60 minutes, ne peut être utilisé qu’une fois et les anciennes demandes sont invalidées. La réponse affichée est identique pour une adresse connue ou inconnue et les demandes connues sont limitées à trois par heure. [OWASP — Forgot Password Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html)

La confirmation d’adresse expire après 24 heures. Le compte non vérifié est limité à l’écran de vérification et à la déconnexion ; le changement d’adresse conserve l’adresse actuelle jusqu’à confirmation de la nouvelle. Pour les inscriptions, le courriel est simulé dans `var/outbox/`, chemin ignoré par Git. [OWASP — Email Validation and Verification](https://cheatsheetseries.owasp.org/cheatsheets/Email_Validation_and_Verification_Cheat_Sheet.html)

## 2. Autorisation, journal et historique

Les droits sont contrôlés côté serveur sur les routes ; l’interface ne sert qu’à guider la navigation. Le journal est réservé à l’administrateur et enregistre notamment les échecs de connexion, suppressions, restaurations, changements de rôle et statuts, sans mots de passe ni jetons. [OWASP — Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html), [OWASP — Logging Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Logging_Cheat_Sheet.html)

L’historique associe chaque transition au statut précédent, au statut suivant, à l’utilisateur et à l’heure. La transition et son événement sont enregistrés dans la même transaction afin d’éviter un état de commande modifié sans trace correspondante. [SQLite — Transactions](https://www.sqlite.org/lang_transaction.html)

## 3. Corbeille et alertes

La suppression logique conserve les commandes et leurs lignes. La restauration porte uniquement sur l’entité supprimée : restaurer un client ne réactive pas d’autres données, car elles n’ont pas été supprimées ; restaurer un produit rend à nouveau disponible le produit lié à ses anciennes lignes. Les clés étrangères empêchent d’effacer les éléments encore liés. [SQLite — Foreign Key Support](https://www.sqlite.org/foreignkeys.html)

Aucun vidage automatique n’est activé ; la suppression définitive reste une action manuelle d’administrateur. Cela évite une purge silencieuse des données d’historique ; le binôme peut décider d’une durée de conservation ultérieurement.

Le seuil de stock bas est défini en base à cinq unités et une commande est signalée en retard si elle reste `en_cours` plus de 30 minutes. Les alertes donnent un libellé, une icône et un lien vers une liste filtrée ; leurs critères sont appliqués dans les requêtes SQL.

## 4. Préférences et perte de connexion

La langue (français ou malagasy) et l’activation des alertes sont stockées par utilisateur en base, puis rechargées à la connexion. Le choix de langue couvre les libellés principaux de navigation ; la traduction complète de chaque écran n’est pas réalisée.

Le navigateur signale la perte et le retour du réseau, conserve les champs dans le formulaire et propose un nouvel envoi. `navigator.onLine` reste un indice, pas une preuve d’accès au serveur ; la réponse réelle de `fetch()` détermine si l’envoi a réussi. Les créations utilisent des jetons d’idempotence ou à usage unique pour bloquer un doublon après un nouvel essai. [MDN — Navigator.onLine](https://developer.mozilla.org/en-US/docs/Web/API/Navigator/onLine), [MDN — Envoi des formulaires avec JavaScript](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Sending_forms_through_JavaScript)

## 5. Interface et contrôle qualité

L’interface réutilise les mêmes boutons, champs et tableaux, avec une mise en page adaptative. WCAG 2.2 AA demande un contraste de 4,5:1 pour le texte courant ; cette valeur doit être mesurée sur les combinaisons effectivement affichées avant de déclarer la vérification terminée. [W3C — Contrast Minimum](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html)

La simulation hors ligne peut être faite avec les outils réseau du navigateur ; il faut essayer une création, couper le réseau pendant l’envoi, puis rétablir le réseau et réessayer. La recette sur téléphone et l’essai du parcours par une personne extérieure doivent être effectués par le binôme : ils ne peuvent pas être attestés par la seule vérification du code.

## Sources complémentaires

- [PHP — `password_verify`](https://www.php.net/manual/en/function.password-verify.php)
- [SQLite — Transactions](https://www.sqlite.org/lang_transaction.html)
- [MDN — Validation côté client et serveur](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation)
- [W3C — WCAG 2.2](https://www.w3.org/TR/WCAG22/)
