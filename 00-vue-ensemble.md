# Quest & Love — Vue d'ensemble

> Le projet en cinq minutes, pour qui ne le connaît pas. Les détails sont dans les documents cités ; en cas d'écart, le [cadrage](01-cadrage/cadrage-unifie.md) fait foi.

## 1. L'application en deux phrases

**Quest & Love** est une application web qui transforme le quotidien d'un couple en jeu : chaque jour, chacun choisit un petit défi pour l'autre, à relever avant minuit. Elle s'adresse aux couples de 20 à 35 ans environ, à l'aise avec le mobile, qui cherchent de la complicité ludique : on y joue par envie, pas pour résoudre un problème ([cadrage § 1](01-cadrage/cadrage-unifie.md#1-identité-et-positionnement), [§ 5](01-cadrage/cadrage-unifie.md#5-cibles-et-contexte-dusage)).

Qui l'utilise : la joueuse qui propose le jeu et invite son partenaire, le partenaire invité plus prudent et, en secondaire, le joueur du soir, qui arrive après midi et trouve la journée blanche (choix assumé, [cadrage § 4.2](01-cadrage/cadrage-unifie.md#42-modèle-temporel-tranché-le-1509)) ([proto-personas](02-recherche-utilisateur/proto-personas.md)).

Ce qu'elle n'est pas : ni une messagerie, ni un réseau social, ni un outil de développement personnel, ni un tracker d'habitudes, ni une application intime ([cadrage § 1](01-cadrage/cadrage-unifie.md#1-identité-et-positionnement)).

## 2. Comment on joue

| Élément | En une ligne | Règle complète |
|---|---|---|
| **Duo** | Deux joueurs s'associent par un code d'invitation ; le duo est fermé. | [Cadrage § 1](01-cadrage/cadrage-unifie.md#1-identité-et-positionnement), [glossaire](GLOSSARY.md) |
| **Journée de jeu** | Le matin, chacun dit s'il joue aujourd'hui ; sans deux « oui », la journée est blanche. | [Cadrage § 4.2](01-cadrage/cadrage-unifie.md#42-modèle-temporel-tranché-le-1509) |
| **Défi** | Chacun reçoit trois défis tirés au sort et en choisit un pour son partenaire ; on découvre le sien quand les deux ont choisi, avant midi ; sinon la journée est blanche. | [Cadrage § 4.1](01-cadrage/cadrage-unifie.md#41-cycle-quotidien-figé), [§ 4.2](01-cadrage/cadrage-unifie.md#42-modèle-temporel-tranché-le-1509), [§ 4.6](01-cadrage/cadrage-unifie.md#46-bibliothèque-et-tirage) |
| **Points de vie** | Chacun part avec 5 points de vie ; un défi non relevé à minuit en coûte un. | [Cadrage § 4.4](01-cadrage/cadrage-unifie.md#44-points-de-vie) |
| **Gages** (lot 2, à venir) | À court de points de vie, le joueur reçoit un gage rédigé par son partenaire. | [Cadrage § 4.5](01-cadrage/cadrage-unifie.md#45-gages-lot-2) |

Le vocabulaire (duo, mission, révélation, journée blanche…) est défini dans le [glossaire](GLOSSARY.md).

## 3. Les écrans

Le parcours principal, de la découverte au défi du jour. Chaque écran porte un code (A1, B2…) repris dans les maquettes, le code et les tickets.

```mermaid
flowchart TB
  accTitle: Parcours principal de Quest & Love
  accDescr: Arrivée : A1 écran d'entrée, puis A2 inscription ou A3 connexion. Appairage : B1 salle d'attente, B2 duo formé et règles. Journée de jeu : C1 accueil du duo, C2 tirage, puis, quand les deux ont choisi, C3 défi reçu. Fin de défi : D1 défi expiré, un point de vie perdu ; D5 à zéro point de vie, retour à cinq.

  A1["A1 · Écran d'entrée"] --> A2["A2 · Inscription"] & A3["A3 · Connexion"]
  A2 & A3 --> B1["B1 · Salle d'attente<br/>code d'invitation"]
  B1 --> B2["B2 · Duo formé<br/>règles du jeu"]
  B2 --> C1["C1 · Accueil du duo<br/>on joue aujourd'hui ?"]
  C1 --> C2["C2 · Tirage<br/>choisir un défi pour l'autre"]
  C2 -->|quand les deux ont choisi| C3["C3 · Défi reçu<br/>à relever avant minuit"]
  C3 -->|non relevé à minuit| D1["D1 · Défi expiré<br/>−1 point de vie"]
  D1 -->|plus de points de vie| D5["D5 · Retour à 5 points de vie"]
```

Autour de ce parcours : les règles du jeu (B3), le profil (F1), la dissolution du duo (F2, D3), la suppression de compte (F3), les pages légales (A4), les erreurs (G1) et l'horloge de démonstration (G2). Liste complète et état de chaque écran : [inventaire des écrans](03-conception/inventaire-ecrans.md) ; carte de navigation : [navigation globale](03-conception/parcours/navigation-globale.png).

## 4. Comment c'est construit

Une application PHP 8.2 sans framework ni bibliothèque, organisée en MVC à contrôleur frontal : un point d'entrée unique, un contrôleur et une vue par écran, les pages étant rendues par le serveur. Les données sont dans MariaDB (MySQL en local). Il n'y a pas de tâche planifiée : les échéances de midi et de minuit sont calculées au chargement de chaque page. L'application est hébergée sur le serveur Azrael de l'université ([application en ligne](https://azrael.sha.univ-poitiers.fr/~mlorenzi/M2/app/public/)). Détails : [doc technique](04-technique/doc-technique.md), décisions d'architecture dans [`docs/adr/`](docs/adr/).

## 5. Où en est le projet

Le lot 1 (duo et défi du jour) est en ligne depuis le 07/12/2026, avec son style définitif ; le lot Retouches est en cours ; le lot 2 (gamification) est prévu de février à mi-mars 2027 ([cadrage § 12](01-cadrage/cadrage-unifie.md#12-rétroplanning)). État lot par lot : [plan de marche](01-cadrage/etat-avancement.md).

## 6. Pour aller plus loin

Tous les documents et où les trouver : [README](README.md#où-trouver-quoi).
