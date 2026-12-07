# Personas — justification et traçabilité

**Auteurs :** Sheyrel, Matteo
**Version 1 — 7 décembre 2026.** Accompagne [`proto-personas.md`](proto-personas.md) (version 2). En cas d'écart, le cadrage unifié fait foi.

Ce document rend visible le chemin des sources aux personas, puis des personas aux décisions de conception, selon la méthode du cours de M2 (Lenevez, 2026, d'après Bornet et Brangier, 2013) :

> donnée → code → dimension → profil → persona → besoin → critère de conception → test

## 0. Statut et sources

**Statut : proto-personas.** Aucune donnée n'a encore été recueillie auprès d'utilisateurs. Le focus group est préparé mais n'a pas été tenu (guide en version 0.3, « séance non tenue »). Le test du couple témoin (cadrage § 5) : [à vérifier, aucun compte rendu dans le dépôt]. Les traits ci-dessous reflètent donc les choix et les hypothèses du binôme, pas la parole d'utilisateurs. Ils restent révisables dès qu'une donnée de terrain arrive.

| Code | Source | Nature |
|---|---|---|
| CU § n | [`cadrage-unifie.md`](../01-cadrage/cadrage-unifie.md), V2.19 du 01/12/2026 | Décisions du projet |
| LC n | [`lean-canvas.json`](../01-cadrage/lean-canvas.json), case n | Hypothèses de marché du binôme |
| FG | [`guide-animation-focus-group.md`](guide-animation-focus-group.md), V0.3 du 07/10/2026 | Hypothèses et questions préparées, sans réponses |
| IE | [`inventaire-ecrans.md`](../03-conception/inventaire-ecrans.md), v2.4 | Écrans du lot 1 |
| PP1 | `proto-personas.md`, version 1 du 14/09/2026 (historique Git) | Intuitions initiales du binôme, sans source |

Le [parcours utilisateur](parcours-utilisateur.md) n'est pas utilisé comme source : il a été construit à partir de PP1 et le citer reviendrait à se citer soi-même.

**Mention « [À compléter] »** : champ pour lequel aucune source n'existe. On ne le remplit pas par vraisemblance.

## 1. Ce que les sources permettent et ne permettent pas

Elles établissent **qui fait quoi dans l'application** : un joueur crée le duo, l'autre le rejoint, et les règles fixent le rythme de la journée (CU § 4, § 8.5). Elles établissent aussi **ce que le binôme suppose** des publics (LC 3, LC 6, FG).

Elles ne disent rien de ce que les gens font réellement : à quelle heure ils ouvrent ce genre d'application, comment ils vivent une perte de points, qui propose l'application dans le couple. Ces points sont des hypothèses à tester (§ 8).

## 2. Grille de codage

| ID | Fait ou énoncé | Code | Dimension possible | Implication |
|---|---|---|---|---|
| S1 | Le duo se forme par un code d'invitation valable 60 min, saisi par le partenaire (CU § 8.5 ; IE B1) | Deux rôles d'entrée distincts | Rôle dans l'adoption | Deux parcours d'arrivée : A1 → A2 → B1 (code à partager) pour l'un, A1 « invitation reçue » → A2 → B1 (code prérempli, validé d'un clic) → B2 pour l'autre |
| S2 | Le partenaire qui n'a pas fini l'onboarding laisse l'autre « en attente de {pseudo} » (CU § 8.5 ; IE B2) | Dépendance de l'un envers l'autre | Rôle dans l'adoption | Variante d'attente de B2, sortie « Quitter mon duo » |
| S3 | Recrutement du focus group : équilibrer « personnes qui lancent les initiatives » et « personnes plutôt sceptiques face aux applis de couple » (FG, Recrutement) | Initiateur / sceptique | Rôle dans l'adoption ; rapport à la pénalité | Le binôme pense déjà en deux profils |
| S4 | Hypothèse H2 : la perte de PV et le gage peuvent être perçus comme « punition », « pression », « culpabilité », « infantilisant » (FG) | Risque de culpabilisation | Rapport à la pénalité | Ton des écrans D1 et D5 |
| S5 | La voix de l'application ne juge jamais le joueur (CU § 8.2) | Réponse éditoriale au risque S4 | Rapport à la pénalité | Textes des écrans d'événement |
| S6 | « Un non, ou une absence de réponse à 12 h, rend la journée blanche : aucun défi, aucune perte de PV » (CU § 4.2) | Droit de ne pas jouer | Rapport à la pénalité | C1 état 1, « Pas aujourd'hui » |
| S7 | « Un couple qui ne se connecte que le soir ne peut pas jouer : la journée est blanche » (CU § 4.2) ; risque « couple jouant uniquement le soir » (CU § 13) | Usage du soir exclu par la règle | Moment d'usage | Bascule à 12 h, C1 « aucun jeu » |
| S8 | Recrutement : « viser au moins 3 participants du soir » ; hypothèse H3 sur la bascule de 12 h (FG) | Usage du soir à vérifier | Moment d'usage | Profil à observer |
| S9 | Cible : jeunes couples de 20 à 35 ans environ, à l'aise avec le mobile, en recherche de complicité ludique (CU § 5) | Cible déclarée | — (commune à tous) | Mobile d'abord |
| S10 | « Interactions rapides et sans charge mentale », temps quotidien sous 2 minutes (LC 6) | Faible effort attendu | — (commune à tous) | Une action principale par écran (CU § 5) |
| S11 | Profils cités : couples récents, installés, joueurs, « souhaitant pimenter leur relation avec des défis plus intimes », souhaitant passer du temps ensemble (LC 3) | Segments marketing | Ancienneté du couple ; registre attendu | Voir § 3 |
| S12 | « Pas une application intime », « pas une messagerie », « pas un tracker d'habitudes » (CU § 1) | Publics exclus | Registre attendu | Persona négatif |
| S13 | Aucune adresse électronique, pseudo libre, aucune photo (CU § 10) | Minimisation | — | Inscription courte (A2) |
| S14 | PP1 : l'invité « n'aime pas les apps qui demandent une adresse e-mail pour juste essayer » | Méfiance envers la collecte | Rapport à la pénalité (attitude prudente) | Rejoint S13, sans source propre |

## 3. Choix des dimensions

Question de tri, reprise du cours : si deux personnes se situent différemment sur cette dimension, conçoit-on autrement un écran, un texte ou une règle ?

| Dimension | Définition | Indices | Effet sur la conception | Retenue | Confiance |
|---|---|---|---|---|---|
| Rôle dans l'adoption | Crée le duo ou le rejoint | S1, S2, S3 | Deux parcours d'arrivée ; A1 en variante « invitation reçue » ; attente en B1 et B2 | Oui | Moyenne : le rôle est imposé par la mécanique, son lien avec l'attitude est supposé |
| Rapport à la pénalité | Perçoit la perte de PV comme un jeu ou comme une culpabilisation | S3, S4, S5, S6, S14 | Ton des écrans D ; mise en avant du « Pas aujourd'hui » ; voix du maître du jeu | Oui | Faible : hypothèse H2, jamais confrontée |
| Moment d'usage | Ouvre l'application le matin, en journée ou seulement le soir | S7, S8 | Bascule de 12 h, journée blanche, texte de C1 « aucun jeu » | Oui | Faible : hypothèse H3, jamais confrontée |
| Ancienneté du couple | Couple récent ou installé | S11 | Aucun écran ni règle ne change | Non | — |
| Registre attendu | Défis drôles ou défis intimes | S11, S12 | Exclu par le cadrage : sert à décrire le persona négatif | Persona négatif | Forte (décision du cadrage) |

L'ancienneté du couple, présente dans PP1 (« 3 ans », « 8 mois ») et dans LC 3, ne passe pas la question de tri : elle est retirée des fiches.

## 4. Matrice des profils

Logique dominante : **attitudes + comportements**. Axes : rôle dans l'adoption × rapport à la pénalité.

| | Vit la pénalité comme un jeu | Craint d'être culpabilisé |
|---|---|---|
| **Crée le duo** | **P1 — Initiateur joueur** | Configuration non traitée : [À compléter], à observer au focus group |
| **Rejoint le duo** | Configuration non traitée : [À compléter], conception identique à P1 une fois le duo formé | **P2 — Invité prudent** |

La troisième dimension, le moment d'usage, traverse la matrice : un joueur du soir peut occuper n'importe quelle case. Elle fonde **P3 — Joueur du soir**, défini par ce seul trait.

La matrice n'attribue pas de note aux personnes. Elle sert à repérer les configurations qui appellent des choix de conception différents.

## 5. Des données aux profils

| Profil | Indices convergents | Ce qui le distingue | Besoins associés | Décisions spécifiques |
|---|---|---|---|---|
| P1 Initiateur joueur | S1, S3, S9, S10 | Porte le duo jusqu'à sa formation | Former le duo vite ; ne pas rester seul face à un écran vide | A2 court ; code partageable (B1) ; message d'attente en B1 et B2 |
| P2 Invité prudent | S1, S3, S4, S6, S14 | N'a pas choisi l'application ; décroche s'il se sent en faute | Comprendre avant de s'engager ; pouvoir dire non | A1 « invitation reçue » ; onboarding passable (B2) ; « Pas aujourd'hui » sans pénalité ; voix qui ne juge pas |
| P3 Joueur du soir | S7, S8 | N'ouvre l'application qu'après 12 h | Comprendre pourquoi il ne peut pas jouer | C1 « aucun jeu » explicite ; onboarding qui annonce la bascule (B2, deuxième règle) |
| N1 Couple en quête d'intime ou de conversation | S11, S12 | Attend ce que le cadrage exclut | — (non servi) | A1 annonce le registre ; aucune messagerie |

**Critères de sécurisation.** Pertinence : chaque trait renvoie à une ligne de la grille. Complétude : les thèmes de la grille (arrivée, pénalité, rythme, registre) sont tous portés par un profil. Exclusivité : le moment du soir n'appartient qu'à P3, la crainte de la culpabilisation qu'à P2, la création du duo qu'à P1.

## 6. Carte synthétique

| Persona | Type | But principal | Besoin distinctif | Frein majeur | Conséquence de conception |
|---|---|---|---|---|---|
| P1 — Sylvianne, initiatrice joueuse | Primaire | Casser la routine du couple par le jeu (CU § 5 ; LC 4) | Former le duo sans friction (S1, S10) | Partenaire qui tarde à rejoindre ou à finir l'onboarding (S2) | A2 minimal, code de B1 partageable, attente explicite en B1 et B2 |
| P2 — Joul, invité prudent | Primaire | Juger si l'application vaut l'effort avant de s'y engager (S3 ; PP1) | Ne jamais se sentir en faute (S4) | Perte de PV vécue comme une punition (S4) | Voix du maître du jeu (CU § 8.2), « Pas aujourd'hui » sans pénalité, onboarding passable |
| P3 — Joueur du soir | Secondaire | Jouer au moment où il est disponible (S8) | Savoir pourquoi la journée est blanche (S7) | La bascule de 12 h l'exclut (S7) | C1 « aucun jeu » clair, règle annoncée dès l'onboarding |
| N1 — Couple en quête d'intime ou de conversation | Négatif | Pimenter la relation ou échanger (LC 3) | — | — | Registre annoncé dès A1 ; demandes de ce type refusées (CU § 1) |

P2 est primaire et non secondaire : sans l'invité, le duo ne se forme pas et aucune journée n'est jouée. P3 est secondaire : le cadrage a choisi de ne pas le servir en priorité (CU § 4.2, « choix assumé »), mais ses besoins ne contredisent pas ceux de P1 et P2 tant qu'on lui explique la règle.

## 7. Justification trait par trait

### P1 — Initiatrice joueuse

| Trait | Source | Confiance | Décision liée |
|---|---|---|---|
| Crée le compte et partage le code | S1 (CU § 8.5 ; IE B1) | Forte (mécanique) | Parcours A1 → A2 → B1 |
| Dans la cible 20–35 ans, à l'aise avec le mobile | S9 (CU § 5) | Moyenne (cible déclarée) | Mobile d'abord |
| Cherche la complicité ludique, l'envie et non le besoin | CU § 1 ; CU § 5 ; LC 4 | Moyenne | Ton drôle, défis du quotidien |
| Attend peu d'effort par jour | S10 (LC 6) | Faible (hypothèse LC) | Une action principale par écran |
| Lance les initiatives dans le couple | S3 (FG) ; PP1 | Faible | Persona primaire |
| Hésitation possible devant le tirage | FG H1 ; PP1 | Faible | Éventail de 3 cartes (C2) |
| Peur que l'usage s'essouffle | LC 6 (70 % des couples 5 jours sur 7) ; PP1 | Faible | Bibliothèque de 50 défis sans répétition (CU § 4.6) |
| Habitudes numériques, applications utilisées, citation | [À compléter] | Nulle | — |

### P2 — Invité prudent

| Trait | Source | Confiance | Décision liée |
|---|---|---|---|
| Rejoint par un code qu'on lui a transmis | S1 (CU § 8.5 ; IE A1 variante) | Forte (mécanique) | A1 « invitation reçue », code conservé |
| Plutôt sceptique envers les applis de couple | S3 (FG) ; PP1 | Faible | Persona primaire distinct de P1 |
| Peut vivre la perte de PV comme culpabilisante | S4 (FG H2) ; PP1 | Faible | Voix qui ne juge pas (CU § 8.2) ; écrans D1 et D5 |
| A besoin de pouvoir dire non | S6 (CU § 4.2) ; question de la carte 2 (FG) | Faible | « Pas aujourd'hui » confirmé, sans pénalité |
| Se méfie de la collecte de données | S14 (PP1 seulement) | Très faible | Rejoint une décision prise pour d'autres raisons (CU § 10) : à ne pas présenter comme sa cause |
| Peut tarder à finir l'onboarding | S2 (CU § 8.5) | Moyenne (risque nommé par le cadrage) | Bouton « Passer » sur chaque écran de B2 |
| Moment d'usage, habitudes, citation | [À compléter] | Nulle | — |

### P3 — Joueur du soir

| Trait | Source | Confiance | Décision liée |
|---|---|---|---|
| N'ouvre l'application qu'après 12 h | S7 (CU § 4.2 ; CU § 13) ; S8 (FG) | Faible : existence supposée, fréquence inconnue | Persona secondaire |
| Ne peut pas jouer, sans pénalité | CU § 4.2 (tableau des réponses) | Forte (règle) | C1 « aucun jeu », journée blanche |
| Ne doit pas se sentir exclu sans explication | CU § 8.2 ; CU § 8.5 (onboarding, deuxième règle) | Moyenne | Bascule annoncée en B2 et rappelée en C1 |
| Rôle dans le duo, attitude, citation | [À compléter] | Nulle | — |

### N1 — Couple en quête d'intime ou de conversation

| Trait | Source | Confiance | Décision liée |
|---|---|---|---|
| Veut des défis intimes | LC 3 | Moyenne (segment cité par le binôme) | Registre exclu de la V1 (CU § 1) |
| Veut échanger dans l'outil | CU § 1 (« pas une messagerie ») | Forte (décision) | Aucune conversation, aucun commentaire |

## 8. Des besoins aux critères de conception

Les écrans du lot 1 étaient conçus avant ces personas. Ce tableau ne prétend donc pas que les personas ont produit ces décisions : il vérifie que chaque besoin trouve une réponse, et signale celles qui manquent. Le cours met en garde contre le persona qui « habille » une décision déjà prise ; c'est la raison de cette précaution.

| Besoin | Persona | Critère de conception | Réponse actuelle | Priorité |
|---|---|---|---|---|
| Former le duo sans friction | P1, P2 | L'invité passe d'un lien reçu à l'onboarding sans ressaisir le code | A1 variante, code conservé jusqu'à B1 (CU § 8.5) | Must (lot 1) |
| Comprendre les règles sans être bloqué | P2 | Chaque écran d'onboarding propose « Passer » ; les règles restent consultables | B2, B3 (CU § 8.5) | Must (lot 1) |
| Pouvoir ne pas jouer sans pénalité | P2, P3 | Un refus ou une absence de réponse ne coûte aucun PV | Journée blanche (CU § 4.2) | Must (lot 1) |
| Ne jamais se sentir jugé | P2 | Aucun texte d'événement ne vise la personne | Voix du maître du jeu (CU § 8.2) ; textes définitifs prévus (CU § 8.3) | Must (lot 1) |
| Savoir pourquoi la journée est blanche | P3 | L'accueil nomme la cause : refus, absence de réponse, choix manquant | C1 « aucun jeu », quatre variantes (IE) | Must (lot 1) |
| Être prévenu à temps pour choisir | P3 | [À compléter] | Aucune notification au lot 1 (CU § 6.5, arbitrage A3) ; courriel et web push en lot 4 | Won't (lot 1) |
| Garder l'envie de revenir | P1 | Pas de répétition avant 50 jours de jeu | Tirage (CU § 4.6) | Must (lot 1) |
| Une conséquence drôle à l'échec | P1 | Le gage reste ludique | Gages (CU § 4.5) | Could (lot 2) |
| Défis intimes, conversation | N1 | — | Exclus (CU § 1) | Won't |

La priorité reprend le découpage en lots du cadrage (CU § 11) ; elle n'en crée pas un nouveau.

## 9. Hypothèses à tester

| Hypothèse | Persona | Où la tester | Critère de lecture |
|---|---|---|---|
| H1 — Trois défis donnent un choix sans paralysie | P1 | Focus group, carte 1 | FG, « Critères de lecture des hypothèses » |
| H2 — PV et gage perçus comme ludiques | P2 | Focus group, cartes 3 et 4 | FG, même section |
| H3 — La bascule de 12 h reste jouable pour les joueurs du soir | P3 | Focus group, carte 2 ; couple témoin | FG, même section |
| H4 — L'invité forme le duo sans aide depuis un lien reçu | P2 | Couple témoin (CU § 14, critère 1) | Duo formé sans intervention du binôme |
| H5 — Les journées blanches dues au choix manquant restent rares | P3 | Couple témoin, trois jours (CU § 5) | [À compléter : seuil à fixer avant le test] |
| H6 — Un visiteur comprend dès A1 que les défis ne sont pas intimes | N1 | Focus group, atelier 3 | [À compléter : seuil à fixer avant le test] |

Boucle attendue : persona → décision → test → donnée → ajustement de l'application et, si nécessaire, du persona.

## 10. Traits retirés de la version 1

Retirés faute de source ; ils pourront revenir s'ils sont confirmés.

| Persona | Trait de la V1 | Raison |
|---|---|---|
| Sylvianne | 26 ans, en couple depuis 3 ans, CDI | Âge précis et situation sans source ; l'ancienneté du couple n'est pas une dimension (§ 3) |
| Sylvianne | Utilise Duolingo et BeReal ; découverte par une story Instagram | Aucune source |
| Sylvianne | Ouvre l'application en tout début ou toute fin de journée | Aucune source, et contradiction : ce trait sert de justification à la bascule de 12 h (CU § 4.2). Il est reporté sur P3, profil à vérifier |
| Sylvianne | Fait des captures d'écran des défis drôles | Aucune source |
| Joul | 31 ans, en couple depuis 8 mois | Même raison que pour Sylvianne |
| Joul | Lit les conditions d'utilisation avant de s'inscrire | Aucune source |
| Les deux | Citations | Inventées : aucun verbatim n'a été recueilli |

Conséquences hors de ce dossier :

- La phrase du cadrage « La persona principale ouvre l'application en tout début ou toute fin de journée » (CU § 4.2) repose sur un trait retiré. Une reformulation est proposée au binôme ; elle se reporte dans le cadrage avant tout autre document.
- Le [parcours utilisateur](parcours-utilisateur.md) décrit encore Sylvianne version 1 ; il est à reprendre.

## 11. Checklist avant rendu

- [x] Les cibles de départ (CU § 5, LC 3) sont présentées comme des hypothèses, pas comme des personas.
- [x] Chaque trait important renvoie à une source, ou porte « [À compléter] ».
- [x] Les dimensions retenues ont un effet sur la conception (§ 3).
- [x] La matrice rend visibles les différences entre profils (§ 4).
- [x] 3 personas distincts et un persona négatif.
- [x] Chaque persona a des implications de conception (§ 6, § 8).
- [x] Les besoins sont priorisés (§ 8).
- [x] Les hypothèses indiquent où et comment les tester (§ 9).
- [ ] Données de terrain : focus group ou entretiens, couple témoin.
- [ ] Fiches graphiques (Figma).
- [ ] Révision des personas après le test du couple témoin.

## Références

Bornet, C., et Brangier, É. (2013). La méthode des personas : principes, intérêts et limites. *Bulletin de psychologie*, 524(2), 115-134. https://doi.org/10.3917/bupsy.524.0115

Lenevez, L. (2026). *Persona* [support de cours]. M2 Web éditorial, Université de Poitiers. Diffusion restreinte, non versionné.

Mulder, S., et Yaar, Z. (2007). *The User Is Always Right: A Practical Guide to Creating and Using Personas for the Web*. New Riders.
