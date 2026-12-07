# Notes d'implémentation — ticket #151, bouton œil des mots de passe (A2, A3)

Ticket isolé, sans spec parente : cette note en tient lieu.

Livré : `app/public/scripts/mot-de-passe.js`, chargé par A2 et A3 ; enveloppe `champ__saisie` et bouton `champ__oeil` dans `composants.css` ; doc technique § 4.3.

- Le script prend tout `.champ input[type="password"]` : F5 (#103, lot 3) n'a qu'à charger `scripts/mot-de-passe.js` à la fin de sa vue, sans autre code.
- L'enveloppe `champ__saisie` n'existe qu'avec JavaScript : sans lui, le champ garde sa pilule pleine largeur, sans marge pour le bouton.
- Le champ repasse en `password` sur `submit` et sur `pagehide` (lien, retour, rechargement : Firefox restaure un champ texte tel quel) ; un envoi bloqué par `required` ne déclenche pas `submit`, le champ reste alors tel que le joueur l'a laissé.
- Manifeste (doc technique § 5) non coché : la ligne des scripts sera recochée par le ticket de clôture du lot.
- Emplacement `oeil` ajouté à la brique `champ` de `03-conception/trames.md` ; report au composant `champ` du Figma de zonage non fait (à faire au prochain tour Figma).
- Vérifié dans le navigateur (Playwright, 390 px) sur A2 et A3 : bouton 44 × 44, `aria-pressed` et nom qui changent, Entrée au clavier, `password` au moment du `submit` et après `pagehide`, `autocomplete` conservé, aucun bouton sans JavaScript. Recette (`scripts/recette.sh`) conforme.
- Laissé tel quel, au choix du binôme : nom qui change et `aria-pressed` ensemble produisent une double annonce (« Masquer le mot de passe, activé ») que l'APG ARIA déconseille ; le ticket demande les deux.
