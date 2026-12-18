# Quest & Love

Application web qui transforme le quotidien d'un couple en jeu : défi du jour tiré au sort, attribué au partenaire, points de vie, gages.

**Binôme :** Sheyrel, Matteo — Master 2
**Document de référence :** [`01-cadrage/cadrage-unifie.md`](01-cadrage/cadrage-unifie.md) (V2.18, 18/11/2026). En cas d'écart entre deux documents, le cadrage fait foi.

## Compte de test

En local seulement : le jeu de démonstration n'est jamais chargé sur Azrael (doc technique § 6.5). Lancer l'application comme décrit dans [Ouvrir l'application en local](#ouvrir-lapplication-en-local).

| Identifiant | Mot de passe | Situation |
|---|---|---|
| `lea` | `Quest-Love-demo-2026!` | En duo avec Tom, mène à l'accueil |
| `tom` | `Quest-Love-demo-2026!` | Le partenaire de Léa, pour jouer l'autre côté du duo |
| `sylvianne` | `Quest-Love-demo-2026!` | Sans duo, mène à la salle d'attente |

Les autres comptes et leur rôle : commentaires de `sql/demonstration.sql`. Après quelques connexions, `php sql/reinitialiser.php` remet l'état de départ.

## Feuille de route

Ce qui est fait et ce qui reste à faire, lot par lot : [plan de marche](01-cadrage/etat-avancement.md). Échéances : [cadrage § 12](01-cadrage/cadrage-unifie.md#12-rétroplanning).

## Modèle de données

Dix tables, noms identiques à `sql/schema.sql`. Toutes existent en base sauf `gage`, prévue au lot 2. Colonnes, contraintes et index : [`04-technique/modele-donnees.md`](04-technique/modele-donnees.md), à valider en S8. Libellé d'un lien : colonne, règle de suppression.

```mermaid
erDiagram
    joueur }o--o| duo : "duo_id, SET NULL"
    participation }o--|| duo : "duo_id, CASCADE"
    participation }o--|| joueur : "joueur_id"
    tirage }o--|| duo : "duo_id, CASCADE"
    tirage }o--|| joueur : "emetteur_id, destinataire_id"
    tirage_proposition }|--|| tirage : "tirage_id, CASCADE"
    tirage_proposition }o--|| defi : "defi_id"
    defi }o--|| categorie : "categorie_id"
    mission |o--|| tirage_proposition : "(tirage_id, defi_id), CASCADE"
    mission }o--|| duo : "duo_id, CASCADE"
    mission }o--|| joueur : "emetteur_id, destinataire_id"
    gage }o--|| duo : "duo_id, CASCADE"
    gage }o--|| joueur : "auteur_id, destinataire_id"
    tentative
```

- `joueur.duo_id` nul = sans duo ; une ligne `duo` naît à la formation et porte toujours deux `joueur` (ADR-0002).
- Dissolution = `DELETE FROM duo` : la cascade efface `participation`, `tirage`, `tirage_proposition`, `mission` et `gage` du duo ; les `joueur` restent.
- `tentative` n'est reliée à rien : limitation des essais de connexion, de code et d'inscription.

## Où trouver quoi

| Dossier | Contenu |
|---|---|
| [`01-cadrage/`](01-cadrage/) | Cadrage unifié (source de vérité), documentation fonctionnelle, Lean Canvas |
| [`02-recherche-utilisateur/`](02-recherche-utilisateur/) | Proto-personas, parcours utilisateur, guide d'animation du focus group |
| [`03-conception/`](03-conception/) | Inventaire des écrans, carte de navigation (maquettes et parcours : Figma, voir ressources externes) |
| [`04-technique/`](04-technique/) | Description technique, modèle de données |
| [`docs/`](docs/) | Décisions d'architecture (`adr/`), guide GitHub Issues, consignes pour les outils de développement (`agents/`) |
| [`GLOSSARY.md`](GLOSSARY.md) | Vocabulaire du domaine : un mot par concept, pour la documentation et le code |
| `00-donnees-sensibles/` | **Local, non versionné** (RGPD) : enregistrements, questionnaires bruts, consentements. Absent du dépôt : chaque membre le crée sur son poste. |
| `00-supports-cours/` | **Local, non versionné** : supports fournis par les enseignants (diffusion restreinte), dont l'exemple de documentation fonctionnelle. |
| [`99-archives/`](99-archives/) | Versions périmées, conservées pour l'historique (wireframes et parcours antérieurs à la V2.9, ancien audit de conformité) |

### Détail des documents

| Document | Rôle | Statut |
|---|---|---|
| `01-cadrage/cadrage-unifie.md` | Cahier des charges. Toute règle est arrêtée ici **avant** d'être codée. | V2.18 (18/11/2026) — journée blanche quand un choix manque à 12 h, défi aléatoire et D2 retirés |
| `01-cadrage/doc-fonctionnelle.md` | Documentation fonctionnelle : écrans, règles, lots. | V1.1 (14/10/2026) — codes d'écrans dans les lots, gestion du temps au lot 1 |
| `01-cadrage/remarques-jury.md` | Suivi des remarques de l'encadrant et du jury : source, statut, réponse ; questions de soutenance anticipées. | V1.1 (14/10/2026) — aucune remarque bloquante |
| `01-cadrage/lean-canvas.json` | Cadrage stratégique : problème, utilisateurs, hypothèses. | Encadrés 7 et 8 à compléter |
| `02-recherche-utilisateur/proto-personas.*` | P1 Sylvianne (initiatrice), P2 Joul (invité prudent), P3 joueur du soir, N1 persona négatif. | Version 2 (07/12/2026) — à confirmer par la recherche utilisateur |
| `02-recherche-utilisateur/personas-justification.md` | Sources, codage, dimensions, matrice et justification des proto-personas. | Version 1 (07/12/2026) |
| `02-recherche-utilisateur/parcours-utilisateur.*` | Customer journey map : découverte → fidélisation. | À reprendre : décrit encore Sylvianne version 1 |
| `02-recherche-utilisateur/guide-animation-focus-group.md` | Déroulé et questions du focus group (2 h, 6 à 8 participants). | v0.3 (07/10/2026) — exercice, séance non tenue |
| `03-conception/inventaire-ecrans.md` | Liste des écrans et avancement du zonage Figma. | v2.4 — lot 1 complet (28/28 cadres), contenu des sections renvoyé aux trames |
| `03-conception/trames.md` | Trames des sections et des briques : rôle, écrans, emplacements, noms communs à Figma et au CSS. | v1 — 19 sections, 8 briques (refonte graphique) |
| `04-technique/doc-technique.md` | Description technique : architecture MVC, mécanismes, interface, manifeste des fichiers par lot, exploitation. Spécification écrite avant le code. | V1.3 (18/11/2026) — rattrapage sans défi aléatoire, annulation à 12 h, barre basse réduite à Accueil |
| `04-technique/modele-donnees.md` | Annexe : tables, contraintes, index, cycle de vie d'une mission. | V1.8 (18/11/2026) — statut `annule`, colonne `origine` retirée de `mission` · **à valider en S8** |

Les fichiers `.json` sont les fichiers de travail générés par l'outil de conception ; les `.md` du même nom en sont la version lisible. Les deux se modifient ensemble.

## Ressources externes

- Fichier Figma de zonage (maquettes du lot 1, 28 cadres) : https://www.figma.com/design/2e82ZImnpQvYrNbE04DlRB/Quest---Love-%E2%80%94-Wireframes--zonage-?node-id=1-2
- Parcours 1 — arrivée et appairage (FigJam) : https://www.figma.com/board/NDb4YHNxJ62zUXGGJ9a3Vn/Quest---Love---Parcours-1-_-arriv%C3%A9e-et-appairage--v3-?node-id=0-1
- Parcours 2 — journée de jeu (FigJam) : https://www.figma.com/board/vBm24iEeigI92RZ99AyWxM/Quest---Love---Parcours-2-_-journ%C3%A9e-de-jeu--v3-
- Parcours 3 — fin de défi et événements (FigJam) : https://www.figma.com/board/UHsyf9H1fFEcpqHKkIm49F/Quest---Love---Parcours-3-_-fin-de-d%C3%A9fi-et-%C3%A9v%C3%A9nements--v3-
- Application déployée : https://azrael.sha.univ-poitiers.fr/~mlorenzi/M2/app/public/
- Code source : https://azrael.sha.univ-poitiers.fr/~mlorenzi/debug.php

## Outillage IA

Déclaration d'usage : le binôme se sert de Claude Code comme assistant. Chaque ligne de code est relue et doit pouvoir être expliquée par l'un ou l'autre membre (ADR-0001) ; les consignes données à l'outil sont dans [`CLAUDE.md`](CLAUDE.md) et [`AGENTS.md`](AGENTS.md).

| Outil | Rôle | Installation |
|---|---|---|
| Ponytail (plugin) | Pousse vers le changement le plus petit, sans toucher aux couches MVC ; audit (`/ponytail-audit`) et registre des raccourcis (`/ponytail-debt TODO(simplif)`) | proposé à l'ouverture du projet (`.claude/settings.json`) |
| claude-code-setup (plugin) | Recommandations de configuration de Claude Code, appliquées seulement après accord | idem |
| Graphify (CLI Python) | Graphe local du code (analyse syntaxique, aucun envoi à un LLM ni au cloud) | `winget install --id=astral-sh.uv -e`, puis `uv tool install graphifyy` |

Graphe : `graphify extract . --code-only` (résultat dans `graphify-out/`, non versionné).

## Environnement local

| Outil | Rôle | Installation |
|---|---|---|
| WAMP, PHP 8.2, MySQL | Faire tourner l'application et `sql/reinitialiser.php` | `bash scripts/installer-wamp.sh` dans Git Bash (doc technique § 6.3) |
| GitHub CLI (`gh`) | Tickets et PR depuis le terminal | `winget install --id GitHub.cli`, puis `gh auth login` |
| Garde-fous | Refus des commits attribués à un outil d'IA | `git config core.hooksPath .githooks`, une fois par clone |

Vérifications mécaniques du code, aussi lancées par la CI à chaque PR : `bash scripts/verifier.sh`. Après une installation, relancer VS Code pour qu'il voie le nouveau PATH.

### Ouvrir l'application en local

Dans Git Bash, à la racine du dépôt :

1. Démarrer WAMP (icône verte) : il fournit MySQL. Une seule fois par clone : copier `app/config/config.exemple.php` en `app/config/config.php` et le remplir.
2. `php sql/reinitialiser.php` : recharge la base avec le jeu de démonstration (à refaire pour rejouer un écran, une connexion consomme l'état de démonstration).
3. `bash scripts/servir.sh` : sert l'application avec `php -S` et affiche l'adresse (premier port libre à partir de 8765, par exemple `http://localhost:8765/`).
4. Ouvrir cette adresse et se connecter avec un compte de démonstration, par exemple `lea` (duo formé, mène à l'accueil). Mot de passe commun : `Quest-Love-demo-2026!`. Les autres comptes et leur rôle : commentaires de `sql/demonstration.sql`.
5. `bash scripts/servir.sh arret` pour arrêter le serveur.

Autre moment de la journée : `bash scripts/servir.sh --decalage '+14 hours'`. Horloge de démonstration (G2) sans toucher à `config.php` : `bash scripts/servir.sh --demo`. Si `php` est introuvable, préfixer le PATH : `export PATH="/c/wamp64/bin/php/php8.2.36:$PATH"`. Procédure de vérification d'un écran : [`docs/agents/verifier-un-ecran.md`](docs/agents/verifier-un-ecran.md).

## Convention de nommage

- Noms de fichiers en minuscules, mots séparés par des tirets, **sans accent ni espace** (les accents cassent l'encodage entre systèmes ; ils restent obligatoires dans le contenu des documents).
- Contenu en français. Exceptions tolérées : termes métier sans équivalent (`lean-canvas`, `lo-fi`).
- Numérotation des dossiers (`01-`, `02-`…) pour forcer l'ordre de lecture. `99-` est réservé aux archives.
- Pas de date dans le nom des documents vivants : git en assure le suivi. Date obligatoire en préfixe `AAAA-MM-JJ_` dès qu'un fichier part dans `99-archives/`.
- Version suffixée `-vNN` uniquement sur un document figé. Jamais `final`, `final2`, `vraiment-final`.
