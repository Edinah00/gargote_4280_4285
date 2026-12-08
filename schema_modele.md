## Schéma relationnel de la base gargote

**role**(**id**, nom)

**utilisateur**(**id**, nom_utilisateur, email, mot_de_passe_hash, #role_id, cree_le)

**categorie**(**id**, nom)

**client**(**id**, nom, email, telephone, cree_le, supprime_le)

**produit**(**id**, nom, prix, #categorie_id, disponible, supprime_le)

**commande**(**id**, #client_id, #utilisateur_id, commande_le, statut, total)

**ligne_commande**(**id**, #commande_id, #produit_id, quantite, prix_unitaire)