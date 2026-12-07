# Quest & Love — Trames des sections et des briques

> 1er décembre 2026 (v1.0), spec #132, ticket #134 ; v1.1 du 2 décembre 2026 (#136) : navigation, jauge de PV, échéance, règle et avatars d'après la combinaison validée (page Figma « Pistes ») ; v1.2 du 2 décembre 2026 (#137) : initiales tranchées, onglet indisponible en pointillés, règle de B2 en \`--fil\` dans la couverture (page Figma « Design system ») ; v1.3 du 2 décembre 2026 : \`carte-duo\` avec initiales en F1, variante \`--texte\` retirée. Fait foi pour le contenu des sections ; l'inventaire des écrans (\`inventaire-ecrans.md\`) y renvoie au lieu de le décrire.
> Vocabulaire : écran, section, trame, brique (\`GLOSSARY.md\`). Nommage des classes, des composants Figma et des jetons : doc technique § 2.4.
> Noms d'emplacements : repris des annotations du zonage Figma (citées entre guillemets dans la colonne « Rôle »), ou de l'élément BEM quand il existe déjà dans les vues.
> Ton de tous les textes : cadrage § 8.1 et § 8.2. Les textes d'interface définitifs sont rédigés en S6 (cadrage § 8.3) ; un exemple « [TEXTE À RÉDIGER] » est le texte d'attente actuel.

## Lire une trame

Chaque section a un **en-tête commun** :

- **Rôle** : ce que fait la section, en une ligne.
- **Écrans** : où elle sert (identifiants de l'inventaire).
- **États et variantes** : chacun donne un modificateur BEM et une propriété de variante Figma (doc technique § 2.4).
- **Code actuel** : la classe qui réalise la section aujourd'hui dans \`app/vues/\`.

Puis ses **emplacements propres**, en tableau : nom (élément BEM et calque Figma), rôle, obligatoire (O) ou facultatif (F), longueur maximale en caractères, exemple réel tiré de l'application.

- Une **longueur maximale** suivie de « (base) » vient d'une colonne ou d'une constante du code ; les autres sont des cibles de conception, pour un écran de 390 px de large.
- Un emplacement marqué **« lot 2, pas encore implémenté »** figure dans un cadre du lot 1 : il réserve sa place, il n'est pas dessiné dans la refonte graphique.
- Un emplacement marqué **« zoné, absent des vues »** est prévu au zonage du lot 1 mais pas encore écrit dans le code : la phase CSS l'ajoute.

**Blocs existants.** Les blocs déjà présents dans les vues gardent leur nom. Deux cas :

- le bloc porte déjà le nom de la section (\`entete-ecran\`, \`navigation\`, \`formulaire\`, \`socle-c1\`, \`carte-defi\`, \`eventail\`, \`panneau-confirmation\`, \`liste-liens\`, \`zone-sensible\`, \`bloc-evenement\`) : ses éléments donnent leurs noms aux emplacements ;
- la section est aujourd'hui écrite dans le **bloc d'écran** (le \`main\`, nommé d'après la clé de route : \`bienvenue\`, \`salle-attente\`, \`onboarding\`, \`regles\`, \`legal\`, \`profil\`, \`quitter-duo\`, \`supprimer-compte\`, \`erreur\`…) ou dans un élément d'une autre section : la phase CSS ajoute la classe de la section en mélange BEM (\`socle-c1__action zone-action\`), sans retirer l'ancienne.

## Sections

### \`entete-ecran\`

- **Rôle** : nomme l'écran et, s'il le faut, ramène à l'écran d'origine.
- **Écrans** : A2, A3, A4, B1, B3, C1, C2, C3, F1, F2, F3.
- **États et variantes** : avec retour (défaut) ; \`--sans-retour\` (C1, F1 avec duo : « En-tête (onglet, sans retour) » ; A2 et A3 depuis le 07/12, cadrage § 16 : le lien alternatif remplace la flèche).
- **Code actuel** : bloc \`entete-ecran\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`retour\` | Flèche ← vers l'écran d'origine, libellé accessible « Retour » (« En-tête + retour → écran d'origine ») | F | 1 | ← (B1 : vers F1) |
| \`titre\` | Nom de l'écran, seul \`h1\` de la page | O | 30 | Salle d'attente |

### \`navigation\`

- **Rôle** : barre basse qui mène aux onglets principaux (cadrage § 8.5).
- **Écrans** : C1 (tous états), F1 avec duo. Jamais sur B2, les écrans d'événement ni les sous-écrans focalisés.
- **États et variantes** : onglet \`--actif\` (\`aria-current="page"\`) : fond plein et \`repere\` (un point) ; onglet \`--indisponible\` (Gages, Historique avant le lot 2), grisé (\`couleur/indisponible\`) et tracé en pointillés, pour ne pas reposer sur la couleur seule (cadrage § 9) ; pas un lien tant que l'onglet n'existe pas.
- **Code actuel** : bloc \`navigation\` (\`gabarits/navigation.php\`) ; picto \`navigation__picto\`, libellé en \`texte-masque\`, onglet indisponible en \`span\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`onglet\` | Un lien par onglet, pictogramme seul (\`picto\`) ; le libellé reste le nom accessible du lien, en texte masqué, jamais affiché (« Navigation · Accueil, Gages, Historique, Profil ») | O | 10 | Accueil · Profil |
| \`repere\` | Point qui marque l'onglet actif, en plus du fond plein | O | — | — |
| \`onglet\` Gages, Historique | Deux onglets du socle C1 | F | 10 | lot 2, pas encore implémenté |

### \`presentation\`

- **Rôle** : présente le jeu au visiteur et l'envoie vers l'inscription ou la connexion.
- **Écrans** : A1.
- **États et variantes** : par défaut ; \`--invitation\` (visiteur arrivé par un lien d'invitation : étiquette, accroche adaptée, code transmis aux deux actions).
- **Code actuel** : bloc d'écran \`bienvenue\`, en mélange avec \`presentation\` (\`presentation--invitation\`).

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`etiquette\` | « invitation reçue », variante \`--invitation\` seulement | F | 20 | invitation reçue |
| \`illustration\` | Brique \`illustration\` (« Illustration d'ambiance ») | F | — | \`medias/illustration-ambiance.svg\` |
| \`accroche\` | Titre de l'écran (« Accroche : ton drôle, sans jargon ») ; code : \`bienvenue__titre\` | O | 30 | Quest & Love · Quelqu'un t'invite à jouer |
| \`promesse\` | Le jeu en une phrase (« Promesse en une phrase ») ; code : \`bienvenue__accroche\` | O | 200 | Chaque jour, tu choisis un défi pour ton partenaire, et lui un pour toi. Relève le tien avant minuit, sinon tu perds un point de vie. |
| \`actions\` | Bouton principal et bouton secondaire ; code : \`bienvenue__actions\` | O | 25 | Créer un compte · J'ai déjà un compte |
| \`liens-legaux\` | Lien vers A4 (« Liens légaux → A4 ») ; code : \`bienvenue__pied\` | O | 40 | Mentions légales et confidentialité |

### \`formulaire\`

- **Rôle** : recueille une saisie et dit, champ par champ, ce qui ne va pas.
- **Écrans** : A2, A3, B1 (code du partenaire).
- **États et variantes** : vierge ; en erreur (au moins une \`zone-erreur\` présente) ; délai après 5 échecs (cadrage § 6.6 : bouton toujours présent, erreur générale datée).
- **Code actuel** : bloc \`formulaire\` ; erreur générale et liens dans le bloc d'écran (\`connexion__erreur\`, \`inscription__erreur\`, \`salle-attente__erreur\`, \`inscription__connexion\`, \`connexion__inscription\`, \`inscription__avertissement\`, \`inscription__conditions\`) ; rappel du code reçu dans le bloc \`invitation\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`invitation\` | Rappel du code reçu par lien (A2, A3) ; code : bloc \`invitation\` | F | 160 | Tu as reçu un code d'invitation : XXXX-XXXX. Il sera prérempli dans la salle d'attente dès que tu seras connecté. |
| \`erreur-generale\` | Brique \`zone-erreur\`, variante générale (« Délai après 5 échecs ») | F | 120 | Trop d'inscriptions depuis ta connexion. Par sécurité, tu pourras réessayer à 14 h 05. |
| \`consigne\` | « Consigne en une phrase » | F | 60 | Tous les champs sont obligatoires. |
| \`champ\` | Brique \`champ\`, une par donnée | O | — | Identifiant · Pseudo · Mot de passe · Code reçu |
| \`criteres\` | Critères du mot de passe en ligne, séparés par des barres obliques, au-dessus du champ : le clavier mobile masque ce qui est dessous (A2) ; chacun coché pendant la frappe par \`mot-de-passe.js\` (cercle vide ou coché, état en texte masqué), sans coche sans JavaScript ; code : \`formulaire__criteres\`, \`formulaire__critere\`, \`formulaire__critere--rempli\`, \`formulaire__etat-critere\` | F | 25 par critère | 12 à 64 caractères / une majuscule / une minuscule / un chiffre / un caractère spécial |
| \`regle\` | Ligne courte sous le champ ; le détail des règles n'est nommé que par les erreurs (A2) | F | 100 | Pour te connecter. Jamais montré à ton partenaire. 3 à 30 caractères, sans espace. |
| \`erreurs\` | Brique \`zone-erreur\` sous le champ (« Zone d'erreur : identifiant, pseudo, mot de passe ») ; code : \`formulaire__erreurs\`, \`formulaire__erreur\` | F | 120 | Ce champ est incorrect. |
| \`avertissement\` | « Avertissement : mot de passe oublié = compte perdu » (A2) | F | 120 | Sans adresse e-mail, un mot de passe oublié ne peut pas être récupéré : ton compte serait perdu. |
| \`mention-conditions\` | « Mention CGU avec lien, sans case → A4 » (A2) | F | 120 | [TEXTE À RÉDIGER] |
| \`action\` | Brique \`bouton\` principal | O | 25 | Créer mon compte · Se connecter · Rejoindre mon partenaire |
| \`lien-alternatif\` | Bascule vers l'autre formulaire (« Pas encore de compte → A2 ») | F | 40 | Déjà un compte ? Se connecter |

### \`code-invitation\`

- **Rôle** : montre au joueur sans duo le code qu'il donne à son partenaire.
- **Écrans** : B1.
- **États et variantes** : valable ; régénéré (même zonage, nouveau code et nouvelle échéance).
- **Code actuel** : \`section\` \`code-invitation\` dans le bloc d'écran \`salle-attente\` ; code dans \`salle-attente__code code-invitation__code\` : une tuile par caractère (\`code-invitation__tuiles\`, \`__tuile\`, \`__separateur\` pour le tiret), \`aria-hidden\`, et le code entier en \`texte-masque\`, lu une seule fois.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`titre\` | Intertitre de la carte (« Carte : ton code d'invitation ») | O | 20 | Ton code |
| \`consigne\` | Ce qu'il faut faire du code | O | 100 | Donne ce code à ton partenaire : il le saisit de son côté, et votre duo se forme. |
| \`code\` | Le code, en gros caractères ; code : \`salle-attente__code\` | O | 9 (base) | XXXX-XXXX |
| \`echeance\` | Brique \`echeance\`, variante code (60 min) | O | 50 | Valable une seule fois, jusqu'à 14 h 05. |
| \`partage\` | « Partager le code (lien, SMS) » | F | 25 | zoné, absent des vues |
| \`nouveau-code\` | Brique \`bouton\` discret (« nouveau code ») | O | 15 | Nouveau code |

### \`etape-onboarding\`

- **Rôle** : fait parcourir les règles au duo qui vient de se former, une règle par écran.
- **Écrans** : B2 ; variante d'attente (B2 · en attente de {pseudo}).
- **États et variantes** : étape 1 à n ; \`--derniere\` (le bouton principal termine l'onboarding) ; \`--attente\` (titre « En attente de {pseudo} », \`carte-duo\`, règles complètes et « Quitter mon duo », sans « Passer »).
- **Code actuel** : bloc d'écran \`onboarding\`, en mélange avec \`etape-onboarding\` ; fil en \`ol\` \`etape-onboarding__fil\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`progression\` | Brique \`progression\` (« Progression de l'onboarding (1 / n) ») ; code : \`onboarding__progression\` | O | 5 | 1 / 3 |
| \`annonce-duo\` | « Annonce du duo · initiales face à face, duo formé, message du maître du jeu » : deux briques \`initiales\` et une phrase ; la combinaison validée la dessine en titre seul (B2, étape 2 : « Votre journée à deux. », à reprendre en S6), seul \`h1\` de chaque étape | F | 80 | Votre journée à deux. |
| \`regle\` | Section \`regle\`, variante \`--fil\` ; code : \`onboarding__titre\`, \`onboarding__texte\` | O | — | voir \`regle\` |
| \`regle-passee\`, \`regle-a-venir\` | Titres des autres règles, en retrait, sur le fil avant et après la règle courante | F | 30 | Un défi pour ton partenaire · Le cœur et minuit |
| \`action\` | Brique \`bouton\` principal (« Suivant, puis Commencer → C1 ») | O | 20 | Suivant · C'est parti |
| \`regles-completes\` | Lien vers B3 (« Règles complètes → B3 ») | O | 20 | Règles complètes |
| \`passer\` | Brique \`bouton\` discret (« Passer (sur chaque écran) → C1 ») | O | 10 | Passer |
| \`quitter\` | Lien vers F2, variante \`--attente\` | F | 20 | Quitter mon duo |

### \`regle\`

- **Rôle** : expose une règle du jeu en deux ou trois phrases.
- **Écrans** : B2 (une par écran), B3 (toutes, en liste).
- **États et variantes** : \`--fil\` (B2 : la règle courante en grand sur un fil qui relie les trois règles, pictogramme en \`illustration\`, texte en encadré ; remplace la carte « Carte : règle présentée · illustration, titre, explication courte » du zonage) ; défaut en liste (B3 : « Section de règle · pictogramme, intertitre, règle en deux ou trois phrases »).
- **Code actuel** : \`section\` \`regle\` dans le bloc d'écran \`regles\` (B3) ; \`li\` \`regle regle--fil\` du fil de B2. Une seule source des textes : \`Regles.php\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`illustration\` | Brique \`illustration\` en B2, pictogramme en B3 | F | — | zoné, absent des vues |
| \`titre\` | Intertitre de la règle | O | 30 | Midi, le grand tournant |
| \`texte\` | La règle, deux ou trois phrases | O | 200 | Tu pars avec 5 points de vie. À minuit, un défi non réalisé s'envole, et un cœur avec lui. |
| règle « gages et contestation » | Quatrième règle de B3 (« Section gages et contestation ») | F | 200 | lot 2, pas encore implémenté |

Hors section, en tête de B3 : l'introduction en une phrase (« Introduction en une phrase », \`regles__intro\`, 80 caractères) : « Voici tout ce qu'il faut savoir pour jouer à deux. »

### \`texte-legal\`

- **Rôle** : affiche une page légale (mentions, confidentialité, conditions) dans un gabarit unique.
- **Écrans** : A4.
- **États et variantes** : une page par paramètre \`page\` (mentions, confidentialité, conditions), même zonage. Tournures impersonnelles : cadrage § 8.1.
- **Code actuel** : bloc d'écran \`legal\` en mélange avec \`texte-legal\`, sélecteur \`legal__pages texte-legal__pages\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`pages\` | Liens entre les trois pages, page courante marquée ; code : \`legal__pages\` | O | 30 | Mentions légales · Confidentialité · Conditions d'utilisation |
| \`date\` | Date de mise à jour (« Titre de la page et date de mise à jour ») | O | 40 | zoné, absent des vues |
| \`intertitre\` | Rubrique (« Corps · intertitre de section puis paragraphes, en défilement ») | O | 40 | Éditeur · Directeur de publication · Hébergeur |
| \`paragraphe\` | Texte de la rubrique | O | — | [TEXTE À RÉDIGER : le binôme qui édite le site, dans le cadre du master, et l'université] |

Le titre de la page est le \`titre\` de \`entete-ecran\`.

### \`socle-c1\`

- **Rôle** : montre le duo face à face pour la journée, sans signe de rivalité (cadrage § 8.5).
- **Écrans** : C1 (colonne A de la bande 02), tous états et cas « aucun jeu ».
- **États et variantes** : un par état de l'accueil (\`EtatAccueil\`) : \`--question\`, \`--attente-partenaire\`, \`--a-tirer\`, \`--defi-envoye\`, \`--defi-revele\`, \`--defi-en-cours\`, \`--defi-realise\`, \`--journee-blanche\`, \`--journee-blanche-sans-choix\`, \`--premier-jour-demain\`.
- **Code actuel** : bloc \`socle-c1\` (\`composants/socle-c1.php\`) ; composant Figma « Socle C1 · Accueil face-à-face ».

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`centre\` | Élément commun au duo (« Jour de jeu · élément commun au duo, centré ») | O | 30 | À toi de piocher |
| \`colonne\` | Une par joueur, symétriques (« Colonne joueur »), joueur à gauche | O | — | — |
| \`colonne\` › \`initiales\` | Brique \`initiales\` (« initiale et pseudo ») ; tranché le 02/12 (#137) : l'initiale dans une bulle ronde colorée ; les avatars dessinés de la combinaison validée restent au lot 3 (cadrage § 8.5) | O | 1 | composant \`initiales.php\`, élément \`socle-c1__initiales\` |
| \`pseudo\` | Pseudo, coupé par « … » s'il déborde | O | 30 (base) | Jade |
| \`colonne\` › \`pv\` | Brique \`jauge-pv\` (« points de vie : forme + chiffre ») ; calque Figma \`pv\` | O | — | composant \`jauge-pv.php\`, élément \`socle-c1__pv\` |
| \`statut\` | État du jour du joueur (« état du jour ») | F | 20 | Défi envoyé |
| \`colonne\` › \`gages\` | Gages en attente (« gages en attente (lot 2) ») | F | 15 | lot 2, pas encore implémenté |
| \`action\` | Section \`zone-action\`, pleine largeur | O | — | voir \`zone-action\` |

Le socle Figma porte aussi l'en-tête et la navigation : ce sont les sections \`entete-ecran\` (\`--sans-retour\`) et \`navigation\`.

### \`zone-action\`

- **Rôle** : dit au joueur où en est sa journée et lui donne la seule action utile.
- **Écrans** : C1, colonne B de la bande 02 : états 1 à 6 et cas « aucun jeu ».
- **États et variantes** : mêmes états que \`socle-c1\`. Variantes de \`--journee-blanche\` sur le seul message (ton refus, celui du partenaire, absence de réponse) ; \`--premier-jour-demain\` ajoute illustration et lien vers B3.
- **Code actuel** : élément \`socle-c1__action\`, mélangé \`zone-action zone-action--<état>\` (C1 ; carte du jour en \`carte-defi--resume zone-action__carte\`, messages en \`zone-action__message\`).

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`question\` | État 1 : « Question « On joue aujourd'hui ? » (deux oui requis) » | F | 30 | On joue aujourd'hui ? |
| \`statut\` | « Statut de la journée » (états 2, 4, aucun jeu) | F | 40 | En attente de révélation |
| \`illustration\` | Brique \`illustration\` : pictogramme d'attente (état 2), révélation (état 5), journée blanche | F | — | zoné, absent des vues |
| \`carte\` | Section \`carte-defi\` : défi envoyé (état 4), défi reçu face cachée (état 5), défi reçu (état 6) | F | — | voir \`carte-defi\` |
| \`message\` | « Message d'attente », annonce ou « Message : refus / refus du partenaire / absence » | F | 160 | Défi envoyé à Owen. Ta mission sera révélée dès que Owen aura pioché la tienne. |
| \`echeance\` | Brique \`echeance\` : « Échéance 12 h + réponse définitive » (états 1, 3) | F | 50 | zoné, absent des vues |
| \`actions\` | Briques \`bouton\` : principal, et secondaire en état 1 ; aucune action aux états 2, 4 et « aucun jeu » (« Aucune action requise (pas de bouton) ») | F | 30 | Oui, on joue · Pas aujourd'hui · Piocher le défi de Owen · Voir mon défi |
| \`defi-hier\` | État 1 : « Défi d'hier + lien discret « contester » » | F | 80 | lot 2, pas encore implémenté |

Hors section, sous le socle : le lien « Quitter mon duo » (\`accueil__quitter\`) et le message d'erreur du bloc d'écran (\`accueil__message\`, brique \`zone-erreur\`).

### \`carte-defi\`

- **Rôle** : montre un défi : sa catégorie, son titre, ce qu'il faut faire.
- **Écrans** : C1 (états 4, 5, 6), C2 (éventail et carte piochée), C3.
- **États et variantes** : \`--cachee\` (face cachée : C2, C1 état 5) ; \`--sortie\` (carte touchée, sortie de l'éventail) ; \`--resume\` (C1 : description coupée à deux lignes) ; statut \`--en-cours\`, \`--realise\`, \`--expire\` (bloc du défi envoyé, C3).
- **Code actuel** : bloc \`carte-defi\` (\`composants/carte-defi.php\`) ; composant Figma « Carte de défi ».

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`categorie\` | Étiquette de catégorie | O | 40 (base) | Complicité |
| \`titre\` | Titre du défi | O | 120 (base), 40 visé | Trois compliments |
| \`description\` | Ce que le destinataire doit faire, de son point de vue (cadrage § 8.4) | O | 140 | Fais trois compliments sincères à ton partenaire avant ce soir, sur trois sujets différents. |
| \`illustration\` | Brique \`illustration\` (C2 carte piochée, C3 : « Illustration du défi ») | F | — | \`medias/illustration-defi.svg\`, \`alt=""\` |
| \`statut\` | « Statut du défi » (C3, défi envoyé en C1) | F | 15 | Défi réalisé |
| \`echeance\` | Brique \`echeance\`, variante minuit (« Échéance : minuit ») | F | 50 | À relever avant 00 h 00. |
| \`origine\` | « Origine : choisi / hasard » : retiré avec le défi aléatoire (cadrage V2.18), à ne pas dessiner | — | — | — |

### \`eventail\`

- **Rôle** : fait piocher au joueur, parmi trois cartes face cachée, le défi de son partenaire.
- **Écrans** : C2.
- **États et variantes** : trois cartes cachées ; \`--pioche\` (une carte sortie et révélée, les deux autres restent à toucher). Sans JavaScript : trois liens empilés (doc technique § 4.3).
- **Code actuel** : bloc \`eventail\` dans le bloc d'écran \`tirage\` ; \`eventail--pioche\`, \`eventail__emplacement\`, \`eventail__action\`, \`eventail__rappel\`, \`eventail__places\`, \`eventail__place\` (\`--vide\` : place laissée par la carte piochée).

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`consigne\` | « Consigne du tirage » | O | 80 | zoné, absent des vues |
| \`echeance\` | Brique \`echeance\`, variante 12 h (« Échéance du choix, 12 h ») en \`--cadran\` | O | 50 | Choix avant 12 h 00, encore 2 h 40. |
| \`emplacement\` | « Emplacement de la carte piochée (vide) », puis la carte piochée (\`carte-defi\`) | O | — | — |
| \`geste\` | « Indication du geste : toucher une carte » | F | 40 | flèche manuscrite en \`::after\` de \`eventail__places\` (décor sans contenu, éventail seulement) |
| \`place\` | Une place par carte, cible d'au moins 44 px (cadrage § 9) | O | — | Carte 1 |
| \`rappel\` | Carte piochée : « Rappel : choix définitif, sans confirmation » | F | 80 | Choix définitif, sans confirmation. |
| \`restantes\` | Carte piochée : « Cartes restantes : toucher pour changer » | F | 40 | zoné, absent des vues |
| \`action\` | Brique \`bouton\` principal, carte piochée seulement | O | 15 | Attribuer |

### \`panneau-confirmation\`

- **Rôle** : fait confirmer une réponse définitive dans un panneau bas, l'écran d'origine restant visible sous un voile.
- **Écrans** : C1 (« pas aujourd'hui »), C3 (« défi réalisé »).
- **États et variantes** : ouvert ; en erreur (réponse après 12 h). Contestation : lot 2, pas encore implémenté.
- **Code actuel** : bloc \`panneau-confirmation\` (\`composants/panneau-confirmation.php\`) ; composant Figma « Panneau bas de confirmation ».

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`poignee\` | Repère visuel du panneau, décoratif | F | — | — |
| \`question\` | La question posée | O | 80 | Tu as réalisé ce défi ? Ta déclaration est définitive. |
| \`consequence\` | Ce que la réponse entraîne (« Conséquence ») | F | 100 | zoné, absent des vues (C1 : journée blanche, réponse définitive) |
| \`erreur\` | Brique \`zone-erreur\` (« Zone d'erreur ») | F | 120 | zoné, absent des vues |
| \`confirmer\` | Brique \`bouton\` principal | O | 30 | Confirmer : défi réalisé |
| \`annuler\` | Brique \`bouton\` secondaire (« Annuler → écran d'origine ») | O | 15 | Annuler |

### \`message-attente\`

- **Rôle** : fait patienter le joueur sans duo, ou lui dit qu'il en a déjà un.
- **Écrans** : B1 (« Attente · illustration et message ») ; B1 · cas déjà en duo.
- **États et variantes** : défaut (en attente du partenaire) ; \`--deja-en-duo\` (message, \`carte-duo\`, retour à l'accueil, « Quitter mon duo »).
- **Code actuel** : bloc \`message-attente\` dans le bloc d'écran \`salle-attente\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`illustration\` | Brique \`illustration\` | F | — | \`medias/illustration-attente.svg\` |
| \`message\` | « Message · tu es déjà en duo ; pour en rejoindre un autre, il faut d'abord quitter celui-ci » | O | 120 | Tu joues déjà avec Owen. Pour rejoindre un autre duo, quitte d'abord ton duo actuel. |
| \`actions\` | \`--deja-en-duo\` : bouton principal et lien vers F2 | F | 25 | Retour à l'accueil · Quitter mon duo |

### \`carte-duo\`

- **Rôle** : rappelle avec qui le joueur forme son duo.
- **Écrans** : B1 · cas déjà en duo, B2 · attente, F1 (avec duo, duo sans accès au jeu).
- **États et variantes** : défaut avec initiales (B1, B2, F1 : « Carte : duo actuel · initiales du duo et pseudo du partenaire »). F1 passe aux avatars (initiales) sur décision du binôme du 02/12 ; la variante \`--texte\` est retirée.
- **Code actuel** : composant \`carte-duo.php\` (B1, B2, F1).

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`initiales\` | Deux briques \`initiales\` face à face | F | 1 | J · O |
| \`texte\` | Phrase qui porte le pseudo du partenaire, coupé par « … » s'il déborde | O | 30 (base) + 20 | Tu es en duo avec Owen |

### \`identite\`

- **Rôle** : montre au joueur son pseudo et son identifiant, lus par lui seul.
- **Écrans** : F1 (tous cas).
- **États et variantes** : aucun.
- **Code actuel** : bloc \`identite\` dans le bloc d'écran \`profil\` (\`identite__libelle profil__libelle\`).

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`pseudo\` | « Identité · pseudo en entier (jamais coupé en base ; « … » en CSS si trop long) » | O | 30 (base) | Jade |
| \`libelle\` | Libellé de l'identifiant ; code : \`profil__libelle\` | O | 40 | Ton identifiant · celui qui t'ouvre la porte |
| \`identifiant\` | « Identifiant de connexion · lu par lui seul, jamais celui du partenaire » | O | 30 (base) | jade |

### \`liste-liens\`

- **Rôle** : rassemble les liens de service du profil, chacun avec une précision.
- **Écrans** : F1 (tous cas).
- **États et variantes** : aucun ; un lien peut être un bouton de formulaire (déconnexion, \`POST\`).
- **Code actuel** : bloc \`liste-liens\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`lien\` | Lien ou bouton (« Règles du jeu → B3 », « Pages légales → A4 », « Se déconnecter → A1 ») | O | 20 | Règles du jeu |
| \`precision\` | Précision au ton du maître du jeu, après « · » | F | 30 | un petit rappel des règles ? |

### \`zone-sensible\`

- **Rôle** : isole les actions irréversibles du profil (« Zone sensible, séparée du reste de l'écran »).
- **Écrans** : F1 (tous cas ; sans duo : suppression seulement).
- **États et variantes** : lien \`--discret\` (suppression de compte).
- **Code actuel** : bloc \`zone-sensible\`.

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`titre\` | Intertitre d'avertissement | O | 40 | Ici, on réfléchit avant de cliquer |
| \`lien\` | Vers F2 (« Quitter mon duo → F2 »), absent sans duo | F | 20 | Quitter mon duo |
| \`lien\` \`--discret\` | Vers F3 (« Supprimer mon compte → F3 ») | O | 25 | Supprimer mon compte |

### \`bloc-evenement\`

- **Rôle** : annonce un événement ou une conséquence, avec une seule issue principale.
- **Écrans** : D1, D3, D5 (gabarit « écran d'événement ») ; F2, F3 (avertissement et confirmation) ; G1 (erreur).
- **États et variantes** : \`--expire\` (D1, variante « jamais découvert » sur le seul texte) ; \`--zero\` (D5) ; \`--dissous\` (D3) ; \`--irreversible\` (F2, F3 : avertissement, action principale et annulation) ; \`--erreur\` (G1 ; variante « action impossible » avec « Réessayer »).
- **Code actuel** : bloc \`bloc-evenement\` (D1, D3, D5, composant \`bloc-evenement.php\`) ; en mélange BEM sur les blocs d'écran \`quitter-duo\`, \`supprimer-compte\`, \`erreur\` (F2, F3, G1).

| Emplacement | Rôle | O/F | Max | Exemple |
|---|---|---|---|---|
| \`progression\` | Brique \`progression\` (« Progression (1 / n) · seulement quand plusieurs événements s'enchaînent ») | F | 5 | zoné, absent des vues |
| \`illustration\` | Brique \`illustration\` | F | — | zoné, absent des vues |
| \`titre\` | « Titre de l'événement » | O | 30 | Défi expiré · Duo dissous · Plus de points de vie |
| \`texte\` | Message du maître du jeu, sans jugement (« Message ») | O | 160 | [TEXTE À RÉDIGER : ton défi n'a pas été réalisé avant minuit ; tu perds 1 PV] |
| \`rappel\` | « Encart de rappel · ce qui s'est passé et son effet » : étiquette, ligne, brique \`jauge-pv\` en D1 et D5 | F | 80 | jauge seule, \`jauge-pv--evenement bloc-evenement__rappel\` (rappel du défi : pas encore lu par le contrôleur) |
| \`avertissement\` | F2, F3 : « Avertissement · action irréversible, conséquence annoncée en une phrase » ; code : \`quitter-duo__avertissement\`, \`supprimer-compte__avertissement\` | F | 160 | Cette action est irréversible. Ton compte et tout ce qui te concerne seront supprimés. |
| \`action\` | Brique \`bouton\` principal (« Continuer → événement suivant, puis C1 ») | O | 30 | [TEXTE À RÉDIGER : revenir à l'accueil] · Quitter mon duo |
| \`action-secondaire\` | F2, F3 : « Annuler → écran d'origine » ; G1 · action impossible : « Réessayer » | F | 15 | Annuler |
| \`gage\` | D5 : « Déclenchement du gage par le partenaire » | F | 80 | lot 2, pas encore implémenté |

## Briques

| Brique | Rôle | Variantes | États | Code actuel |
|---|---|---|---|---|
| \`bouton\` | Déclenche une action ou mène à un écran ; une action principale par écran | principal (défaut), \`--secondaire\`, \`--discret\` | repos, survol, focus visible, appuyé ; cible d'au moins 44 px (cadrage § 9) | \`bouton\`, \`bouton--secondaire\` ; le discret est aujourd'hui le bloc \`lien\` (« Nouveau code », « Passer »), qui garde son nom |
| \`champ\` | Recueille une donnée : libellé, critères (mot de passe de A2), saisie, oeil, règle, erreur | texte, mot de passe, code ; \`oeil\` : mot de passe seulement, posé par \`mot-de-passe.js\`, absent sans JavaScript (doc technique § 4.3) | vide, rempli, focus, en erreur (\`aria-invalid\`, \`aria-describedby\`) ; oeil affiché ou masqué (\`aria-pressed\`) | élément \`formulaire__champ\` ; \`champ__saisie\` et \`champ__oeil\` posés par \`mot-de-passe.js\` (A2, A3), ainsi que la coche des critères \`formulaire__etat-critere\` (A2) |
| \`zone-erreur\` | Dit en texte ce qui a échoué, à côté de ce qui l'a causé | sous un champ, générale (en tête d'écran ou de panneau) | absente, présente | \`formulaire__erreur\`, \`connexion__erreur\`, \`inscription__erreur\`, \`salle-attente__erreur\`, \`accueil__message\`, \`tirage__message\` |
| \`echeance\` | Donne l'heure limite en texte statique et, pour le défi, le temps restant (doc technique § 3.8, § 4.3) | 12 h (participation, choix), minuit (défi), code d'invitation (60 min) ; \`--cadran\` (C2 : part de la matinée écoulée en cadran circulaire, \`cadran\`, \`reste\`, \`legende\` ; dessin statique calculé par le serveur à l'affichage, sans décompte, à côté du texte statique : \`echeance.js\` reste réservé à C3, doc technique § 4.3) | en cours, passée | bloc \`echeance\`, \`echeance__reste\` (C3) ; \`echeance--cadran eventail__echeance\` (C2 : \`echeance__cadran\`, \`echeance__disque\`, \`echeance__reste\`, \`echeance__legende\`) |
| \`jauge-pv\` | Montre les points de vie par une forme et un chiffre, jamais par la couleur seule (cadrage § 8.5) : cinq \`coeur\`, un par point, le cœur perdu reste dessiné en creux (\`--perdu\`), puis le \`chiffre\` (« 4 PV ») | colonne du socle, événement (perte en D1, remise à 5 en D5) | 5 à 1 PV, perte en cours | composant \`jauge-pv.php\` (\`--colonne\` en C1) |
| \`initiales\` | Représente un joueur par l'initiale de son pseudo (avatars graphiques : lot 3) | joueur, partenaire | aucun | composant \`initiales.php\` (\`--joueur\`, \`--partenaire\`) |
| \`progression\` | Situe l'écran dans une suite : « 1 / n » | onboarding, événements enchaînés | étape courante | élément \`onboarding__progression\` |
| \`illustration\` | Porte la chaleur ponctuelle aux quatre moments du cadrage § 8.5 ; décorative, texte de remplacement vide | ambiance (A1), attente (B1, C1 état 2), règle, révélation, défi, journée blanche, événement, erreur | aucun | \`img.illustration\` servie par \`medias/illustration-<variante>.svg\` ; seule \`defi\` exportée (C2, C3), les autres absentes des vues (\`TODO(simplif)\` de G1) |

## Couverture du zonage

Chaque cadre des bandes 01 à 04 (28 cadres) et les sections qui le composent :

| Cadre | Sections |
|---|---|
| A1 · Accueil public | \`presentation\` |
| A2 · Inscription | \`entete-ecran\`, \`formulaire\` |
| A3 · Connexion | \`entete-ecran\`, \`formulaire\` |
| A4 · Pages légales | \`entete-ecran\`, \`texte-legal\` |
| B1 · Salle d'attente — code et saisie | \`entete-ecran\`, \`message-attente\`, \`code-invitation\`, \`formulaire\` |
| B1 · cas : déjà en duo | \`entete-ecran\`, \`message-attente\` (\`--deja-en-duo\`), \`carte-duo\` |
| B2 · onboarding des règles | \`etape-onboarding\`, \`regle\` (\`--fil\`) |
| B2 · variante : en attente de {pseudo} | \`etape-onboarding\` (\`--attente\`), \`carte-duo\` |
| B3 · Règles du jeu | \`entete-ecran\`, \`regle\` |
| C1 · état 1 à état 6 (6 cadres) | \`entete-ecran\`, \`socle-c1\`, \`zone-action\`, \`carte-defi\` (états 4 à 6), \`panneau-confirmation\` (état 1, note de variante), \`navigation\` |
| C1 · cas : aucun jeu aujourd'hui | \`entete-ecran\`, \`socle-c1\`, \`zone-action\`, \`navigation\` |
| C2 · éventail de 3 cartes | \`entete-ecran\`, \`eventail\`, \`carte-defi\` (\`--cachee\`) |
| C2 · carte piochée | \`entete-ecran\`, \`eventail\` (\`--pioche\`), \`carte-defi\` |
| C3 · Défi reçu | \`entete-ecran\`, \`carte-defi\`, \`panneau-confirmation\` |
| D1, D3, D5 (3 cadres) | \`bloc-evenement\` |
| F1 · avec duo | \`entete-ecran\` (\`--sans-retour\`), \`identite\`, \`carte-duo\`, \`liste-liens\`, \`zone-sensible\`, \`navigation\` |
| F1 · cas : duo sans accès au jeu | \`entete-ecran\`, \`identite\`, \`carte-duo\`, \`liste-liens\`, \`zone-sensible\` |
| F1 · cas : sans duo | \`entete-ecran\`, \`identite\`, \`liste-liens\`, \`zone-sensible\` |
| F2 · Dissolution du duo | \`entete-ecran\`, \`bloc-evenement\` (\`--irreversible\`) |
| F3 · Suppression de compte | \`entete-ecran\`, \`bloc-evenement\` (\`--irreversible\`) |
| G1 · Écrans d'erreur | \`bloc-evenement\` (\`--erreur\`) |
