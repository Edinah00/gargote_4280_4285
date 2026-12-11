# Charte visuelle — Gargote

## Identité

Le nom de l’application est **Gargote**. Son logo représente une marmite avec de la vapeur. Il est affiché dans l’en-tête, à côté du nom, et fourni en SVG local (`public/img/logo.svg`).

## Couleurs et typographie

Les valeurs sont reprises de `public/css/app.css` :

| Usage | Valeur |
|---|---|
| Fond de page | `#FAF7F2` |
| Surface des cartes | `#FFFFFF` |
| Texte principal | `#1F2937` |
| Texte secondaire | `#4B5563` |
| Couleur principale | `#B45309` |
| Accent et focus clavier | `#D97706` |
| Succès | `#166534` sur `#DCFCE7` |
| Erreur | `#B91C1C` sur `#FEE2E2` |

La police est la pile locale `Inter, system-ui, -apple-system, "Segoe UI", sans-serif`, avec une pile système pour les titres. Aucune police externe n’est chargée.

## Composants et ton

Les boutons ont trois niveaux : principal (action courante), secondaire (retour ou annulation) et danger (suppression ou annulation irréversible). Les champs, tableaux et cartes partagent les mêmes bordures et rayons. Les boutons et champs ont une hauteur minimale de 44 px. Le focus clavier est signalé par un contour visible.

Les messages sont courts, polis, sans jargon et s’adressent à vous à la deuxième personne du pluriel. Leur texte et leur symbole complètent la couleur.

## Contraste

Les paires de texte et de fond sont déclarées dans `public/css/app.css` et contrôlées par `python3 tests/contraste.py`. La palette initiale passe les paires vérifiées. L’état désactivé, auparavant atténué par une opacité de `0,55`, utilise maintenant le texte `#4B5563` sur `#E5E7EB`, soit **6,10:1**. La paire déclarée la plus faible est de **3,19:1** pour le focus `#D97706` sur `#FFFFFF` (seuil composants : 3:1). Le ratio de texte courant le plus faible est **4,70:1** (`#B45309` sur `#FAF7F2`). La première valeur est consignée dans `etu004285/flightphp-2/Flightphp-Avancement-20261208.md`.
