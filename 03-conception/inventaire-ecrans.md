# Quest & Love — Inventaire des écrans (v2.4)

> 1er décembre 2026 (v2.4) : colonne « Sections » ; le contenu des sections est décrit dans les trames (`trames.md`), qui font foi, et n'est plus repris ici (spec #132).
> 18 novembre 2026 (v2.3) : D2 « le hasard a choisi pour toi » retiré avec le défi aléatoire ; variante « un des deux n'a pas choisi » ajoutée à C1 « aucun jeu ». Référence : cadrage unifié V2.18.
> v2.2 du 18 septembre 2026 : remplace l'inventaire v2.1. Répercute la reprise du zonage (retour enseignant sur la lisibilité). Référence : cadrage unifié V2.9.
> Organisation identique au fichier Figma de zonage : **une page unique, une bande par parcours** (sections 00 à 05).
> Statut : ✅ zoné · ⬜ à zoner. Lot 2 : zones en pointillés sur les cadres du lot 1, écrans dédiés en bande 05.
> Nommage des cadres : `ID · Écran — état` ; cas particuliers « cas : … » ; précisions en pastille sous le titre.
> Une variante ou un dialogue standard n'a plus systématiquement son propre cadre : elle est documentée en note sous le cadre concerné quand le zonage ne change pas.
> Navigation : un écran « sans navigation » n'a pas de barre basse ; un lien de retour reste permis. La barre gagne un onglet quand la page correspondante existe.

## Bande 01 — Arrivée et appairage (périmètre A)

| ID | Écran / état | Sections | Lot | Statut |
|---|---|---|---|---|
| A1 | Accueil public | \`presentation\` | 1 | ✅ |
| A1 | Accueil public · variante : invitation reçue (note sous le cadre A1, pas de cadre dédié) | \`presentation\` | 1 | ✅ |
| A2 | Inscription (sans flèche retour depuis le 07/12 : lien vers A3, retour vers A1 par le navigateur ; code conservé) | \`entete-ecran\`, \`formulaire\` | 1 | ✅ |
| A3 | Connexion (délai après 5 échecs, code conservé ; sans flèche retour depuis le 07/12 : lien vers A2) | \`entete-ecran\`, \`formulaire\` | 1 | ✅ |
| A4 | Pages légales (gabarit unique) | \`entete-ecran\`, \`texte-legal\` | 1 | ✅ |
| B1 | Salle d'attente (flèche ← vers F1 ; erreurs : propre code, expiré (60 min) ou régénéré, délai) | \`entete-ecran\`, \`message-attente\`, \`code-invitation\`, \`formulaire\` | 1 | ✅ |
| B1 | Salle d'attente · cas : déjà en duo (flèche ← vers C1) | \`entete-ecran\`, \`message-attente\`, \`carte-duo\` | 1 | ✅ |
| B2 | Duo formé + onboarding des règles (une règle par écran) | \`etape-onboarding\`, \`regle\` | 1 | ✅ |
| B2 | Duo formé + onboarding · variante : en attente de {pseudo} (même route, \`&etape=attente\`) | \`etape-onboarding\`, \`carte-duo\` | 1 | ✅ |
| B3 | Règles du jeu (retour vers l'écran d'origine, à la même étape quand l'origine est B2) | \`entete-ecran\`, \`regle\` | 1 | ✅ |

## Bande 02 — Journée de jeu (colonnes : A · zone d'action : B)

Tous les états de C1 : \`entete-ecran\`, \`socle-c1\`, \`zone-action\`, \`navigation\` ; la colonne « Sections » ne donne que ce qui s'y ajoute.

| ID | Écran / état | Sections | Lot | Statut |
|---|---|---|---|---|
| C1 | État 1 : on joue aujourd'hui ? (porte en variante la confirmation « pas aujourd'hui ») | \`panneau-confirmation\` | 1 | ✅ |
| C1 | État 2 : attente du partenaire | — | 1 | ✅ |
| C1 | État 3 : à toi de piocher | — | 1 | ✅ |
| C2 | Tirage · éventail de 3 cartes | \`entete-ecran\`, \`eventail\`, \`carte-defi\` | 1 | ✅ |
| C2 | Tirage · carte piochée | \`entete-ecran\`, \`eventail\`, \`carte-defi\` | 1 | ✅ |
| C1 | État 4 : défi envoyé, en attente de révélation | \`carte-defi\` | 1 | ✅ |
| C1 | État 5 : révélation | \`carte-defi\` | 1 | ✅ |
| C1 | État 6 : défi reçu en cours (porte en variante l'ancien état 7 : défi réalisé) | \`carte-defi\` | 1 | ✅ |
| C3 | Défi reçu · en cours / confirmation « réalisé » / réalisé (sans navigation, sans mention de contestabilité) | \`entete-ecran\`, \`carte-defi\`, \`panneau-confirmation\` | 1 | ✅ |
| C1 | Cas : aucun jeu aujourd'hui (journée blanche en 4 variantes, dont « un des deux n'a pas choisi », ou premier jour de jeu demain en variante) | — | 1 | ✅ |

## Bande 03 — Fin de défi et événements

| ID | Écran / état | Sections | Lot | Statut |
|---|---|---|---|---|
| D1 | Défi expiré, −1 PV (variante « jamais découvert ») | \`bloc-evenement\` | 1 | ✅ |
| D5 | 0 PV, retour à 5 | \`bloc-evenement\` | 1 | ✅ |
| D3 | Duo dissous (partenaire) | \`bloc-evenement\` | 1 | ✅ |

## Bande 04 — Profil, duo et système (périmètre A)

| ID | Écran / état | Sections | Lot | Statut |
|---|---|---|---|---|
| F1 | Profil — avec duo (barre basse, onglet Profil actif) | \`entete-ecran\`, \`identite\`, \`carte-duo\`, \`liste-liens\`, \`zone-sensible\`, \`navigation\` | 1 | ✅ |
| F1 | Profil · cas : duo sans accès au jeu (duo formé, pas encore activé : sans barre basse, flèche ← vers B2) | \`entete-ecran\`, \`identite\`, \`carte-duo\`, \`liste-liens\`, \`zone-sensible\` | 1 | ✅ |
| F1 | Profil · cas : sans duo (accès depuis B1, sans barre basse, flèche ← vers B1) | \`entete-ecran\`, \`identite\`, \`liste-liens\`, \`zone-sensible\` | 1 | ✅ |
| F2 | Dissolution du duo (écran dédié, retour à l'écran d'origine) | \`entete-ecran\`, \`bloc-evenement\` | 1 | ✅ |
| F3 | Suppression de compte (écran dédié, sans mot de passe) | \`entete-ecran\`, \`bloc-evenement\` | 1 | ✅ |
| G1 | Écrans d'erreur (page introuvable ; variante : erreur serveur ou action impossible, ex-G2) | \`bloc-evenement\` | 1 | ✅ |
| G2 | Horloge de démonstration (heure simulée, trois boutons « 11 h 59 », « 23 h 59 », « Lendemain 9 h », confirmation « il est maintenant… » ; n'existe que démonstration active, atteinte par la mention du pied de page, sans barre basse) | \`entete-ecran\`, \`bloc-evenement\` | Retouches | ⬜ |

## Bande 05 — Lot 2 · gamification

| ID | Écran / état | Lot | Statut |
|---|---|---|---|
| C3+ | Défi envoyé réalisé : lien discret « contester », confirmation, contesté | 2 | ⬜ |
| D1+ | Défi expiré, −2 PV (gage en attente) | 2 | ⬜ |
| D4 | Défi contesté, perte de PV | 2 | ⬜ |
| D5+ | 0 PV : gage déclenché | 2 | ⬜ |
| D6 | Partenaire : rédige le gage | 2 | ⬜ |
| D7 | Gage contesté, retour en attente | 2 | ⬜ |
| E1 | Rédaction d'un gage | 2 | ⬜ |
| E2 | Liste des gages en attente | 2 | ⬜ |
| E3 | Détail d'un gage | 2 | ⬜ |
| E4 | Historique | 2 | ⬜ |

## Lot 3 (non zoné)

F4 Statistiques du couple · F5 Changement de mot de passe / pseudo · avatars graphiques.

## Avancement lot 1

28 cadres zonés sur 28 (34 avant la reprise du 18/09 : sept cadres fusionnés en notes de variante sur le cadre qui reste ; un cadre ajouté le 06/11 pour la variante d'attente de B2 ; cadre D2 retiré le 18/11 avec le défi aléatoire ; un cadre ajouté avec la spec F1, #104, pour le cas « duo sans accès au jeu »). Lot 1 complet et relu pour la lisibilité. Reste la bande 05 (lot 2).