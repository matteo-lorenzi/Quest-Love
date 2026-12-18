# Quest & Love

Application web qui transforme le quotidien d'un couple en jeu : chaque jour, chacun choisit un défi pour l'autre, à relever avant minuit. Projet de Master 2 du binôme Sheyrel et Matteo.

**Pour comprendre le projet en cinq minutes : [vue d'ensemble](00-vue-ensemble.md).** En cas d'écart entre deux documents, le [cadrage](01-cadrage/cadrage-unifie.md) fait foi.

## Où trouver quoi

| Je veux… | Document |
|---|---|
| **Comprendre le produit** | [Vue d'ensemble](00-vue-ensemble.md) : l'application, comment on joue, les écrans, l'état du projet |
| **Suivre l'avancement** | [Plan de marche](01-cadrage/etat-avancement.md) : fait, en cours, à faire, lot par lot · échéances : [cadrage § 12](01-cadrage/cadrage-unifie.md#12-rétroplanning) |
| **Connaître les règles et le périmètre** | [Cadrage unifié](01-cadrage/cadrage-unifie.md) : cahier des charges, toute règle y est arrêtée avant d'être codée · [documentation fonctionnelle](01-cadrage/doc-fonctionnelle.md) : écrans, règles, lots · [Lean Canvas](01-cadrage/lean-canvas.json) (encadrés 7 et 8 à compléter) |
| **Connaître les utilisateurs** | [Proto-personas](02-recherche-utilisateur/proto-personas.md) et leur [justification](02-recherche-utilisateur/personas-justification.md) · [parcours utilisateur](02-recherche-utilisateur/parcours-utilisateur.md) (à reprendre : décrit encore la première version des personas) · [guide du focus group](02-recherche-utilisateur/guide-animation-focus-group.md) (séance non tenue) |
| **Voir les écrans** | [Inventaire des écrans](03-conception/inventaire-ecrans.md) · [trames des sections et des briques](03-conception/trames.md) · [carte de navigation](03-conception/parcours/navigation-globale.png) · [références visuelles](03-conception/references/notes.md) · maquettes Figma : [ressources externes](#ressources-externes) |
| **Coder** | [Doc technique](04-technique/doc-technique.md) : architecture MVC, mécanismes, manifeste des fichiers par lot, exploitation · [modèle de données](04-technique/modele-donnees.md) · [décisions d'architecture](docs/adr/) · [notes d'implémentation](docs/agents/notes/) · [consignes pour les agents](AGENTS.md) |
| **Parler la langue du projet** | [Glossaire](GLOSSARY.md) : un mot par concept, pour la documentation et le code |
| **Lancer l'application** | [Ouvrir l'application en local](#ouvrir-lapplication-en-local) · [comptes de test](#compte-de-test) · poste de développement : [doc technique § 6.7](04-technique/doc-technique.md#67-poste-de-développement) |
| **Gérer tickets et PR** | [Guide GitHub Issues](docs/guide-github-issues.md) · [organisation Git](04-technique/doc-technique.md#62-organisation-git) |
| **Lire les retours de l'encadrant** | [Suivi des remarques](01-cadrage/remarques-jury.md) et questions de soutenance anticipées |

Hors dépôt : `00-donnees-sensibles/` (local, non versionné, RGPD : enregistrements, questionnaires bruts, consentements) et `00-supports-cours/` (local, supports des enseignants, diffusion restreinte). Chaque membre les crée sur son poste. Les versions périmées (wireframes et parcours antérieurs à la V2.9, ancien audit) sont dans [`99-archives/`](99-archives/). Chaque document porte sa version et sa date en tête.

## Compte de test

En local seulement : le jeu de démonstration n'est jamais chargé sur Azrael (doc technique § 6.5). Lancer l'application comme décrit dans [Ouvrir l'application en local](#ouvrir-lapplication-en-local).

| Identifiant | Mot de passe | Situation |
|---|---|---|
| `lea` | `Quest-Love-demo-2026!` | En duo avec Tom, mène à l'accueil |
| `tom` | `Quest-Love-demo-2026!` | Le partenaire de Léa, pour jouer l'autre côté du duo |
| `sylvianne` | `Quest-Love-demo-2026!` | Sans duo, mène à la salle d'attente |

Les autres comptes et leur rôle : commentaires de `sql/demonstration.sql`. Après quelques connexions, `php sql/reinitialiser.php` remet l'état de départ.

## Ouvrir l'application en local

Dans Git Bash, à la racine du dépôt :

1. Démarrer WAMP (icône verte) : il fournit MySQL. Une seule fois par clone : copier `app/config/config.exemple.php` en `app/config/config.php` et le remplir.
2. `php sql/reinitialiser.php` : recharge la base avec le jeu de démonstration (à refaire pour rejouer un écran, une connexion consomme l'état de démonstration).
3. `bash scripts/servir.sh` : sert l'application avec `php -S` et affiche l'adresse (premier port libre à partir de 8765, par exemple `http://localhost:8765/`).
4. Ouvrir cette adresse et se connecter avec un compte de démonstration, par exemple `lea` (duo formé, mène à l'accueil). Mot de passe commun : `Quest-Love-demo-2026!`. Les autres comptes et leur rôle : commentaires de `sql/demonstration.sql`.
5. `bash scripts/servir.sh arret` pour arrêter le serveur.

Autre moment de la journée : `bash scripts/servir.sh --decalage '+14 hours'`. Horloge de démonstration (G2) sans toucher à `config.php` : `bash scripts/servir.sh --demo`. Si `php` est introuvable, préfixer le PATH : `export PATH="/c/wamp64/bin/php/php8.2.36:$PATH"`. Procédure de vérification d'un écran : [`docs/agents/verifier-un-ecran.md`](docs/agents/verifier-un-ecran.md).

## Ressources externes

- Fichier Figma de zonage (maquettes du lot 1, 28 cadres) : https://www.figma.com/design/2e82ZImnpQvYrNbE04DlRB/Quest---Love-%E2%80%94-Wireframes--zonage-?node-id=1-2
- Parcours 1 — arrivée et appairage (FigJam) : https://www.figma.com/board/NDb4YHNxJ62zUXGGJ9a3Vn/Quest---Love---Parcours-1-_-arriv%C3%A9e-et-appairage--v3-?node-id=0-1
- Parcours 2 — journée de jeu (FigJam) : https://www.figma.com/board/vBm24iEeigI92RZ99AyWxM/Quest---Love---Parcours-2-_-journ%C3%A9e-de-jeu--v3-
- Parcours 3 — fin de défi et événements (FigJam) : https://www.figma.com/board/UHsyf9H1fFEcpqHKkIm49F/Quest---Love---Parcours-3-_-fin-de-d%C3%A9fi-et-%C3%A9v%C3%A9nements--v3-
- Application déployée : https://azrael.sha.univ-poitiers.fr/~mlorenzi/M2/app/public/
- Code source : https://azrael.sha.univ-poitiers.fr/~mlorenzi/debug.php

## Usage de l'IA

Le binôme se sert de Claude Code comme assistant. Chaque ligne de code est relue et doit pouvoir être expliquée par l'un ou l'autre membre (ADR-0001) ; les consignes données à l'outil sont dans [`CLAUDE.md`](CLAUDE.md) et [`AGENTS.md`](AGENTS.md), les outils dans la [doc technique § 6.7](04-technique/doc-technique.md#67-poste-de-développement).
