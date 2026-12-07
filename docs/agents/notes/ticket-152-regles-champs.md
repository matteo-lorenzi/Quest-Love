# Notes d'implémentation — ticket #152, règles des champs raccourcies (A2)

Ticket isolé, sans spec parente. Suite : #153 (coche des critères pendant la frappe).

Livré : écran A2 (`a2-inscription.php`), critères `formulaire__criteres` / `formulaire__critere` dans `composants.css`, emplacements `criteres` et `regle` de `03-conception/trames.md`, terme « Critère du mot de passe » dans `GLOSSARY.md`, doc technique (règles des comptes).

- Identifiant et pseudo : une ligne courte **sous** le champ, avant l'erreur. Mot de passe : les cinq critères en liste au-dessus du champ (le clavier mobile masque ce qui est dessous), puis la ligne CNIL sur les mots de passe refusés sous le champ.
- Critères en texte sur une ligne, séparés par des barres obliques (choix du binôme, au lieu des pastilles prévues par le ticket). La barre est un `::after` au texte de remplacement vide, placé en fin de ligne ; un critère n'est jamais coupé (`white-space: nowrap`). Deux lignes à 320 px.
- Pour #153 : la liste porte `id="criteres-mdp"`, chaque critère est un `li.formulaire__critere`, dans l'ordre longueur, majuscule, minuscule, chiffre, caractère spécial. Le champ la cite en tête de `aria-describedby` (`criteres-mdp regle-mdp [erreur-mdp]`). Le JS ajoute l'état sans changer le texte des critères. Aucune classe « masqué visuellement » n'existe encore dans `base.css` : #153 doit la créer pour le texte « fait » / « manquant ». Une icône ajoutée devant chaque critère allonge la ligne : revérifier à 320 px.
- Libellés des critères avec article (« une majuscule ») au lieu de « majuscule » seul : lus par `aria-describedby`, ils forment une phrase sans préfixe masqué. Textes à relire en S6.
- Vérifié (Playwright via le module de `scripts/recette`) : à 1280 px, critères sur une ligne, sans débordement ; à 320 px, avec et sans JavaScript, deux lignes, aucun débordement, `aria-describedby` des trois champs, erreurs après envoi sous la ligne courte. Recette (`scripts/recette.sh`) conforme.
- Report au composant `champ` du Figma de zonage non fait (à faire au prochain tour Figma).
