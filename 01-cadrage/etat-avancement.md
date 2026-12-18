# Quest & Love — État d'avancement

> **Plan de marche** : ce qui est fait, ce qui est en cours, ce qui reste à faire, lot par lot. Seule source de l'état réel du projet.
> Ce document ne fixe aucune date : le périmètre des lots est au [cadrage § 11](cadrage-unifie.md#11-périmètre-par-lots), les échéances au [cadrage § 12](cadrage-unifie.md#12-rétroplanning), qui font foi.
>
> **État au 18 décembre 2026.** Mise à jour : à la main, dans la PR du ticket qui change un statut (`Closes #N`).

Dépôt GitHub : https://github.com/matteo-lorenzi/Quest-Love · Application en ligne : https://azrael.sha.univ-poitiers.fr/~mlorenzi/M2/app/public/

## Prochaine action

Écrire la vue d'ensemble du projet (#174), puis ramener le README à un point d'aiguillage (#175).

## Vue par lot

Chaque case porte son statut en toutes lettres ; la couleur ne fait que le redoubler. Le tableau sous le diagramme en donne la version texte complète.

```mermaid
flowchart TB
  accTitle: État d'avancement de Quest & Love, lot par lot
  accDescr: Les lots se suivent de haut en bas. Socle, lot 1 (17 écrans sur 17) et refonte graphique sont faits. Retouches est en cours, un ticket sur deux fait. Lot 2 est à faire, 10 écrans. Lot 3 est à faire, optionnel. Lot 4 n'est pas développé. À côté des lots, la piste documentation et pilotage est en cours, deux tickets sur quatre faits.

  S["Socle<br/>FAIT"]:::fait
  L1["Lot 1 · Duo et défi du jour<br/>FAIT · 17 écrans sur 17"]:::fait
  RG["Refonte graphique<br/>FAIT"]:::fait
  RT["Retouches<br/>EN COURS · 1 ticket sur 2"]:::encours
  L2["Lot 2 · Gamification<br/>À FAIRE · 10 écrans"]:::afaire
  L3["Lot 3 · Confort<br/>À FAIRE · optionnel"]:::afaire
  L4["Lot 4 · Perspectives<br/>NON DÉVELOPPÉ"]:::afaire
  DP["Hors lot · Documentation et pilotage<br/>EN COURS · 2 tickets sur 4"]:::encours

  S --> L1 --> RG --> RT --> L2 --> L3 --> L4

  classDef fait fill:#d9d9d9,stroke:#555555,color:#222222
  classDef encours fill:#ffe45c,stroke:#111111,stroke-width:3px,color:#000000
  classDef afaire fill:#ffffff,stroke:#111111,stroke-dasharray:4 3,color:#000000
```

| Lot | Statut | Fait | Reste à faire |
|---|---|---|---|
| Socle | Fait | Noyau MVC, routeur, horloge, garde-fous de la CI | — |
| 1 — Duo et défi du jour | Fait, en ligne sur Azrael depuis le 07/12 | A1, A2, A3, A4, B1, B2, B3, C1, C2, C3, D1, D3, D5, F1, F2, F3, G1 | Mentions légales manquantes à demander à l'université pour A4 (#127, à faire par le binôme) |
| Refonte graphique | Fait (03/12) | Trames, direction graphique, design system ; feuilles de style appliquées à tous les écrans | — |
| Retouches | En cours | G2 Horloge de démonstration (spec #165) | Mise en service de G2 sur Azrael et répétition sur deux téléphones (#168, à faire par le binôme) |
| 2 — Gamification | À faire | — | C3+, D1+, D4, D5+, D6, D7, E1, E2, E3, E4 : contestation, gages, pénalité doublée, historique |
| 3 — Confort | À faire, optionnel (cadrage § 11) : n'entre que si le lot 2 est fini (cadrage § 12) | — | Catégories, statistiques (F4), changement de mot de passe et de pseudo (F5, #103), avatars |
| 4 — Perspectives | Non développé, documenté en recul réflexif | — | Défis personnalisés, preuve photo, courriel, web push, récupération de compte |
| Hors lot — Documentation et pilotage | En cours | Cadrage : lot Retouches et calendrier jusqu'en mars 2027 (#172) ; plan de marche (#173) | Vue d'ensemble (#174), README en point d'aiguillage (#175) |

## Hors code

| Jalon | Statut |
|---|---|
| Validation de la conception fonctionnelle | Fait (07/10) |
| Maquettes du lot 1 (Figma, 28 cadres) | Fait |
| Bibliothèque de défis | Fait |
| Textes d'interface définitifs (cadrage § 8) | À confirmer : en retard au 07/12 |
| Lot 1 fonctionnel de bout en bout | Fait (27/11) |
| Lot 1 en ligne sur Azrael | Fait (07/12) |
| Validation du schéma de la base par l'encadrant | En retard : non tenue en S8, replanifiée avant les tables du lot 2 |
| Couple témoin recruté et testé | À faire, ou expliquer pourquoi ce n'a pas été possible ; échéance au cadrage § 16 (décision 13) |
| Personas et Lean Canvas finalisés | En cours : personas en version 2, encadrés 7 et 8 du Lean Canvas à compléter |
| Gel du code, audit d'accessibilité, captures, vidéo et sauvegarde | À faire |
| Dossier, recul réflexif, support de soutenance | À faire |

L'échéance de chaque jalon est au [cadrage § 12](cadrage-unifie.md#12-rétroplanning), sauf quand la ligne cite une autre section.
<!-- TODO(simplif): statuts écrits à la main, à automatiser s'ils dérivent du code -->
