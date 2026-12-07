# Notes d'implémentation — ticket #153, coche des critères du mot de passe (A2)

Ticket isolé, sans spec parente. Suit #152 (note `ticket-152-regles-champs.md`).

Livré : coche des critères dans `app/public/scripts/mot-de-passe.js` ; `formulaire__etat-critere` et `formulaire__critere--rempli` dans `composants.css` ; attributs `data-min`, `data-max` et `data-critere` sur la liste de A2 ; commentaires de concordance dans `CompteService` ; doc technique § 4.3 et trames (emplacement `criteres`, brique `champ`).

- Même script que le bouton œil, pas un quatrième fichier : il porte tout ce qui touche aux champs mot de passe ; la coche ne s'active que si `#criteres-mdp` existe (A2), A3 n'a que l'œil.
- Le lien vue → script passe par `data-critere` (clé du tableau `$criteres` de la vue) et non par l'ordre des `li` : réordonner les critères ne décale pas les tests.
- Tests recopiés de `CompteService::inscrire()` (mêmes classes Unicode), signalé des deux côtés : à changer ensemble. Aucun test automatique ne garde la concordance (`tester.sh` ne couvre pas le JS). Le serveur reste seul juge : l'espace au bord compte comme spécial côté navigateur, l'erreur vient à l'envoi.
- Texte d'état en `texte-masque` (bloc utilitaire de `composants.css`), entre parenthèses : « une majuscule (manquant) » se lit sans confondre l'état avec le critère suivant. Écoute avec un vrai lecteur d'écran à faire en S6, avec la relecture des textes.
- Cercle vide et cercle coché ont la même largeur : la ligne ne bouge pas en cochant. Avec les dessins, les critères prennent trois lignes à 320 px (deux sans JavaScript).
- Vérifié (Playwright via `scripts/recette`, 320 px) : état de départ tout manquant, frappe progressive, espace au milieu, accents et émoji, « é » décomposé (NFC), trop long, collage ; aucun `aria-live` ; aucun débordement ; sans JavaScript ni dessin ni texte masqué.
