# Quest & Love — Description technique

> **Statut : spécification.** Décrit ce qui doit être construit, avant écriture du code. Sert de brief d'implémentation pour les lots 1 et 2, et de support à la validation du schéma de données en S8.
> Référence : cadrage unifié V2.18 (18/11/2026) · inventaire des écrans v2.3. **En cas d'écart, le cadrage fait foi.**
> Les règles du jeu ne sont pas recopiées ici : ce document y renvoie (« cadrage § 4.2 »). Une règle recopiée est une règle qui divergera.
> Modèle de données : annexe [`modele-donnees.md`](modele-donnees.md).
>
> **Version 1.3 — 18 novembre 2026.** Journée blanche quand un choix manque à 12 h (cadrage V2.18) : le rattrapage annule les missions non révélées au lieu d'attribuer un défi aléatoire (§ 3.2 à 3.4), D2 et l'origine de mission retirés (§ 2.1, § 2.3, § 4.2, § 5.1, § 6) ; barre basse réduite à l'onglet Accueil au lot 1 (§ 4.1) ; jeu de défis provisoire (§ 5.1).
> Version 1.2 du 14 octobre 2026 : suite au courriel de l'enseignant du 12/10 : horloge et simulation du temps (§ 3.8, remarque n° 5 du 07/10), déconnexion en `POST` (§ 3.6), méthode des bases de données (§ 6.3), tests avec PHPUnit (§ 6.4), politique de commentaires (§ 2.4), contraintes d'hébergement précisées (§ 1.1, § 6.1) ; règles des comptes renvoyées au cadrage § 6.6 (§ 3.6, § 3.7) ; courriel retiré du lot 3 (§ 5.3, § 7, arbitrage A3) ; phpMyAdmin sur Azrael et accès de l'enseignant au dépôt confirmés (§ 6.3, § 6.4).
> Version 1.1 du 9 octobre 2026 : passage à un MVC à contrôleur frontal après le retour de l'enseignant ([ADR-0001](../docs/adr/0001-controleur-frontal-mvc.md)) ; noms du code alignés sur le glossaire (`joueur`, `duo`, `tirage`). Version 1.0 du 18 septembre 2026.

## Sommaire

1. [Description synthétique](#1-description-synthétique)
2. [Architecture](#2-architecture)
3. [Mécanismes](#3-mécanismes)
4. [Interface](#4-interface)
5. [Lots](#5-lots)
6. [Exploitation](#6-exploitation)
7. [Idées pour la suite](#7-idées-pour-la-suite)

---

## 1. Description synthétique

Auteurs : Sheyrel, Matteo

Pitch :

> **Quest & Love** transforme le quotidien d'un couple en jeu.
>
> Chaque matin, trois défis tirés au sort. Chacun en choisit un — pas pour soi, pour l'autre. Dès que les deux ont choisi, chacun découvre le défi qu'il a reçu. Il reste jusqu'à minuit pour le relever.
>
> Un défi non relevé coûte un point de vie. À court de points, c'est le partenaire qui rédige le gage.
>
> Drôle, quotidien, jamais intime. Un duo fermé, pas de conversation, pas de score : juste ce qu'il faut de hasard pour n'avoir rien à négocier.

Application : `https://azrael.sha.univ-poitiers.fr/~mlorenzi/M2/app/public/`

Code source : `https://azrael.sha.univ-poitiers.fr/~mlorenzi/debug.php`

### 1.1 Contraintes d'hébergement

| Contrainte | Conséquence technique |
|---|---|
| Serveur Azrael, HTTPS obligatoire | Sessions PHP natives, cookie `Secure` et `HttpOnly` |
| PHP 8.2 | `password_hash()`, PDO, types de retour, énumérations |
| MariaDB 10, moteur InnoDB | Transactions et verrous disponibles ; schéma validé avant implémentation (S8) |
| Aucune tâche planifiée | Expiration, révélation et annulation à 12 h calculées au chargement de page (§ 3.2) |
| Pas de gestionnaire de dépendances | Aucune bibliothèque tierce, ni côté serveur ni côté client ; l'outil de test reste hors de `app/` et hors du dépôt (§ 6.4) |
| `.htaccess` pris en compte (courriel du 12/10) | Racine servie non modifiable : dossiers internes fermés par `.htaccess`, application jointe par `M2/app/public/` (§ 6.1) |
| Pas d'accès SSH, seulement SFTP (courriel du 12/10) | Déploiement par SFTP ; tests et réinitialisation des bases exécutés en local (§ 6.3, § 6.4) |
| `debug.php` déposé à la racine | Consultation du code source par le jury, dès S2 |

Détail des contraintes : cadrage § 3.

### 1.2 Choix d'ensemble

- **MVC à contrôleur frontal, rendu côté serveur** — un point d'entrée unique, un contrôleur et une vue par écran de l'inventaire ; le JavaScript n'ajoute que du confort (§ 4.3).
- **Aucune étape de construction** — le dossier `app/` est déployable par simple copie.
- **Aucune API** — pas d'échange JSON en lot 1 ; les formulaires postent puis redirigent (motif POST / redirection / GET).
- **Français dans le code** — fichiers, fonctions, tables et colonnes en français sans accent, conformément à la convention de nommage (§ 6.2).
- **Une transaction par écriture métier** — toute écriture touchant les points de vie ou une mission s'exécute dans une transaction avec verrou (§ 3.2).

---

## 2. Architecture

MVC à contrôleur frontal : un seul fichier public reçoit toutes les requêtes et les distribue aux contrôleurs. Décision et alternatives : [ADR-0001](../docs/adr/0001-controleur-frontal-mvc.md).

### 2.1 Arborescence

Le code vit dans `app/`, seul dossier copié sur Azrael (`~mlorenzi/M2/app/`). Seul `app/public/` est joignable par une URL.

- **`app/public/`** — racine web
  - `index.php` — contrôleur frontal : amorce, routage, rendu
  - `styles/` — `base.css`, `composants.css`, `ecrans.css`
  - `polices/` — les quatre polices du design system en WOFF2 et leur licence (`LICENCE.md`), servies par l'application (cadrage § 10)
  - `scripts/` — `eventail.js`, `echeance.js`, `mot-de-passe.js`
  - `medias/` — pictogrammes (brique `illustration`, SVG exportés de Figma, première ligne en commentaire XML) et avatars générés
- **`app/noyau/`** — mécanique commune, sans règle du jeu
  - `amorce.php` — autoloader, fuseau, session, jeton CSRF, connexion PDO
  - `Routeur.php` — table de routage, préconditions d'accès, aiguillage vers le contrôleur, lecture du joueur connecté (`joueurConnecte`)
  - `CodeRecu.php` — code d'invitation d'un lien, gardé en session par A2 et A3 jusqu'à B1
  - `Bdd.php` — connexion PDO, mode exception, jeu de caractères `utf8mb4`
  - `Securite.php` — jeton CSRF
  - `Vue.php` — rendu d'une vue dans le gabarit, fonction d'échappement unique, format des durées `heuresMinutes()` (C2, C3)
- **`app/controleurs/`** — un contrôleur par écran de l'inventaire (table § 2.3)
- **`app/modeles/`** — le M du MVC, en trois rôles
  - `entites/` — les objets du domaine et leurs états : `Joueur`, `Duo`, `Participation`, `Defi`, `Tirage`, `Mission` ; énumérations `StatutMission`, `Reponse`
  - `depots/` — le seul endroit où s'écrit du SQL : `JoueurDepot`, `DuoDepot`, `ParticipationDepot`, `DefiDepot`, `TirageDepot`, `MissionDepot`, `TentativeDepot`
  - `services/` — les règles du jeu et les transactions : `CompteService`, `AppairageService`, `JourneeService`, `TirageService`, `MissionService`, `PointsDeVieService`, `RattrapageService` ; textes des règles `Regles` (source unique de B2 et B3)
- **`app/vues/`** — le V du MVC
  - `gabarits/` — `entete.php`, `pied.php`, `navigation.php`
  - `composants/` — `socle-c1.php`, `carte-defi.php`, `panneau-confirmation.php`, `bloc-evenement.php`, `jauge-pv.php`, `initiales.php`, `carte-duo.php`
  - `ecrans/` — une vue par écran, préfixée de son code : `c1-accueil.php`, `c2-tirage.php`…
- **`app/config/`** — `config.exemple.php` versionné ; `config.php` non versionné (identifiants de base)

Hors de `app/`, jamais déployés : `sql/` (`schema.sql`, `defis.sql`, `demonstration.sql`) et `tests/`.

Arborescence du lot 1. Les lots suivants n'ajoutent pas de dossier : leurs contrôleurs, entités, services et vues se rangent dans les dossiers existants. Liste complète : § 5.

### 2.2 Cycle d'une requête

1. `public/index.php` inclut `noyau/amorce.php` : autoloader, fuseau `Europe/Paris`, session, connexion PDO, jeton CSRF. Il lit l'heure du serveur une seule fois, dans `$maintenant`, puis, si la démonstration est active, la fait passer par l'horloge de démonstration (§ 3.8). Il transmet au routeur l'heure du jeu, l'heure réelle de la même lecture (inactivité de la session) et l'état de la démonstration (G2).
2. Le routeur lit `?ecran=` ; un écran absent de la table renvoie vers G1 (page introuvable), comme G2 quand la démonstration est désactivée. La session inactive depuis plus de 2 h, en heure réelle, est vidée.
3. Si un joueur est connecté, le routeur appelle `RattrapageService`, qui rejoue les échéances manquées (§ 3.2). Aucune sortie n'a encore été émise : une redirection reste possible.
4. Si le rattrapage a produit des événements à montrer, le routeur redirige vers l'écran `evenement`.
5. Le routeur vérifie les préconditions d'accès de l'écran (public, connecté, en duo) et redirige le cas échéant (§ 3.6).
6. En `POST`, le routeur valide le jeton CSRF, puis le contrôleur appelle un service et redirige ; en `GET`, le contrôleur lit les données et rend sa vue.
7. Une redirection (`Routeur::rediriger`) et une erreur HTTP (404, 403, 405) ne terminent pas le processus : elles lèvent `Redirection` ou `ErreurHttp`, que `public/index.php` attrape pour envoyer `Location` ou, tampons de sortie vidés, afficher G1, puis terminer. C'est le seul `exit` du cycle ([ADR-0004](../docs/adr/0004-sortie-par-exception.md)). Toute autre exception va au gestionnaire de `amorce.php` : détail au journal, tampons de sortie vidés (`Vue::rendre` en ouvre un), puis G1 seule en 500 ; la session n'est pas touchée.

### 2.3 Table de routage

Une ligne par écran du lot 1. Le code renvoie à l'inventaire des écrans et aux parcours ; il préfixe le nom de la vue.

| `?ecran=` | Code | Contrôleur | Accès |
|---|---|---|---|
| `bienvenue` (défaut) | A1 | `BienvenueControleur` | public |
| `inscription` | A2 | `InscriptionControleur` | public |
| `connexion` | A3 | `ConnexionControleur` | public |
| `deconnexion` | — | `ConnexionControleur` | connecté, `POST` seulement (§ 3.6) |
| `legal` | A4 | `LegalControleur` | public |
| `salle-attente` | B1 | `SalleAttenteControleur` | connecté |
| `onboarding` | B2 | `OnboardingControleur` | en duo ; renvoi vers C1 si l'étape d'accès est « accès au jeu » (§ 3.6) |
| `regles` | B3 | `ReglesControleur` | connecté |
| `accueil` | C1 | `AccueilControleur` | en duo, étape « accès au jeu » (sinon renvoi vers B2) |
| `tirage` | C2 | `TirageControleur` | en duo, étape « accès au jeu » (sinon renvoi vers B2) |
| `defi-recu` | C3 | `DefiRecuControleur` | en duo, étape « accès au jeu » (sinon renvoi vers B2) |
| `evenement` | D1, D3, D5 | `EvenementControleur` | connecté |
| `profil` | F1 | `ProfilControleur` | connecté |
| `quitter-duo` | F2 | `QuitterDuoControleur` | en duo |
| `supprimer-compte` | F3 | `SupprimerCompteControleur` | connecté |
| `erreur` | G1 | `ErreurControleur` | public |
| `horloge` | G2 | `HorlogeDemonstrationControleur` | public, seulement si la démonstration est active (sinon G1, page introuvable) ; réglage en `POST` (§ 3.8) |

### 2.4 Conventions de code

- **Temps serveur uniquement** — `date_default_timezone_set` sur `Europe/Paris` dans `amorce.php` ; aucune date issue d'un formulaire de jeu n'est acceptée ; l'horloge de démonstration ne se règle que par les trois moments de G2 (§ 3.8). Cadrage § 6.3.
- **L'heure en paramètre** — tout service qui dépend de l'heure reçoit `DateTimeImmutable $maintenant` ; seul `index.php` lit l'horloge. C'est ce qui rend minuit, 12 h et le changement d'heure testables sans attendre. Les horodatages écrits en base viennent aussi de `$maintenant`, jamais de `NOW()` en SQL (§ 3.8).
- **Bornes de journée par le calendrier** — `DateTimeImmutable` sur `today` et `tomorrow`, décalages par `modify` ; jamais d'addition de 86 400 secondes.
- **Contrôleurs fins** — un contrôleur lit la requête, appelle un service, puis redirige ou rend sa vue. Aucune règle du jeu ni aucun SQL dans un contrôleur ou une vue.
- **SQL dans les dépôts seulement**, en requêtes préparées sans exception, y compris pour les entiers issus de l'URL et les requêtes sans paramètre. Contrôlé par `scripts/verifier.sh` (`->query(` refusé dans `app/modeles/depots/`).
- **Échappement à la sortie** — une seule fonction d'échappement, appelée dans les vues ; aucun texte libre n'est écrit sans elle.
- **Redirection après écriture** — tout `POST` se termine par `Routeur::rediriger()`, refus compris (l'exception `Redirection` que `index.php` transforme en en-tête `Location`, [ADR-0004](../docs/adr/0004-sortie-par-exception.md)) : le message à montrer passe par la session et le GET qui suit le lit une seule fois (modèle : `ConnexionControleur`). Contrôlé par `scripts/verifier.sh` et, à l'exécution, par le routeur.
- **Un écran, un contrôleur, une vue** — un écran de l'inventaire ne se rend jamais depuis deux vues différentes.
- **États en énumérations PHP** — statuts de mission, réponses de participation ; jamais de chaînes libres.
- **Français sans accent partout** — classes, méthodes, cas d'énumération, tables et colonnes : `MissionDepot::trouverEnCoursParDestinataire()`, `StatutMission::EnCours`. Suffixes de rôle en français : `Controleur`, `Depot`, `Service`.
- **Vocabulaire du glossaire** — les noms du code suivent `GLOSSARY.md` : `Joueur`, `Duo`, `Tirage`, `Mission`, jamais « utilisateur », « couple » ou « pioche ».
- **HTML sémantique** — `header`, `main`, `nav`, `section`, `article`, `form`, `button` avant tout `div` ; classes CSS en BEM français : `carte-defi`, `carte-defi__titre`, `carte-defi--realise`.
- **Sections, briques et BEM** — un type de section ou une brique (`03-conception/trames.md`, qui fait foi pour leurs noms) est un bloc BEM et un composant Figma du même nom ; un emplacement de sa trame est un élément BEM et un calque Figma du même nom ; une variante ou un état est un modificateur BEM et une propriété de variante Figma (`etat=realise` ↔ `carte-defi--realise`). Un élément qui porte ses propres modificateurs (`navigation__onglet--actif`, `jauge-pv__coeur--perdu`) devient un composant d'emplacement nommé `bloc/element` (`navigation/onglet`), dont les instances gardent le nom de l'emplacement. Un bloc déjà présent dans les vues garde son nom ; une section écrite aujourd'hui dans un bloc d'écran reçoit sa classe en mélange BEM (`socle-c1__action zone-action`), sans retirer l'ancienne. Un nom de calque ne porte ni modificateur (`onglet --actif`) ni donnée (`avatar-jade`) : sur un dessin à plat, l'état se lit au dessin et devient une propriété de variante dans le composant.
- **Jetons de style sur deux niveaux** — les primitifs sont nommés d'après leur valeur et aucun composant ne les emploie ; les sémantiques sont nommés d'après leur rôle et pointent vers un primitif. Pas de jeton par composant. Les paramètres d'une classe utilitaire (`texte-ajuste`) ne sont pas des jetons : ils sont déclarés avec leur classe, dans `composants.css`. Tant qu'un sémantique n'a pas de primitif, il porte la valeur brute (typographie et forme de `base.css`, sans primitif).
- **Nom d'un jeton** — `--categorie-role-variante`, français sans accent, minuscules et tirets, du général au précis ; rôle et variante seulement s'ils servent : `--police`, `--couleur-texte`, `--couleur-fond-carte`, `--couleur-texte-discret`. Échelles numérotées pour `--espace-*`, `--rayon-*`, `--bordure-*`, `--ombre-*`, `--taille-*` (`--espace-1` à `--espace-5`). Les variables actuelles de `base.css` suivent cette forme.
- **Jetons dans Figma** — le chemin de la variable remplace les tirets par des `/` (`couleur/texte/discret`) ; son code syntax Web porte le nom CSS exact (`var(--couleur-texte-discret)`), que le Dev Mode affiche tel quel.
- **Simplicité vérifiable** — pas de classe mère, pas de conteneur d'injection, pas d'abstraction « au cas où » : chaque fichier doit pouvoir être expliqué ligne par ligne par l'un ou l'autre membre du binôme. Ce qui ne passe pas ce test est simplifié (ADR-0001).
- **Commentaires** — chaque fichier commence par une ligne qui donne son rôle, son code d'écran, son lot et son périmètre. Ensuite, on commente le *pourquoi* d'une décision non évidente, jamais le *quoi* que le code dit déjà : objectif, qu'une personne extérieure puisse reprendre le code. Exception assumée : `public/index.php`, `noyau/Routeur.php` et l'écran de référence A3 (`ConnexionControleur`, sa vue, `CompteService`), écrits en premier, sont annotés étape par étape, avec les numéros du § 2.2, pour servir de support d'apprentissage du MVC.

---

## 3. Mécanismes

Huit entrées : ce que fait le mécanisme, quand il se déclenche, ce qu'il écrit. Les règles du jeu restent au cadrage, en renvoi de fin d'entrée.

### 3.1 Journée de jeu et participation

- **Service** : `JourneeService`.
- **Identifiant de journée** : une date `AAAA-MM-JJ` calculée en `Europe/Paris`. C'est la clé de `participation` et de `tirage`.
- **Trois bornes** : ouverture à 00 h, bascule à 12 h, expiration à minuit.
- **Fonctions attendues** : journée courante, bascule du jour, minuit suivant, test « avant la bascule ».
- **Écriture de la participation** : une ligne par joueur et par jour. L'unicité en base est ce qui rend la réponse définitive et rend le double clic inoffensif.
- **Refus hors délai** : une réponse reçue après la bascule est rejetée par comparaison à l'horodatage serveur, avec un message en texte ; l'accueil est rechargé dans son état réel.
- **Changement d'heure** : les bornes étant calculées par le calendrier, un jour de 23 h ou 25 h ne demande aucun traitement.
- **Règle** : cadrage § 4.1, § 4.2, § 6.3.

### 3.2 Rattrapage paresseux, concurrence et événements

Le mécanisme central : il remplace la tâche planifiée absente et rejoue tout ce qui aurait dû se produire depuis la dernière visite.

- **Service** : `RattrapageService`, appelé par le routeur pour tout joueur connecté, une fois par requête, avant toute sortie.
- **Opérations, dans cet ordre, à l'intérieur d'une seule transaction** (ordre fixé par la revue de #59 : une révélation constatée en retard expire dans le même rattrapage) :
  1. constat de la dissolution du duo (D3), signalée une seule fois ;
  2. révélation des missions dont la condition est remplie ;
  3. après la bascule de 12 h, annulation des missions non révélées (journée blanche, § 3.4) ; aucun défi n'est attribué à la place d'un joueur ;
  4. expiration des missions échues au statut « en cours », avec perte de points de vie ;
  5. passage à zéro : le capital tombé à 0 remonte aussitôt à 5 (D5, empilé juste après le D1 qui l'a causé).
- **Verrou** : les lignes `joueur` des deux joueurs sont verrouillées en écriture pour la durée de la transaction. C'est la protection contre la double pénalité quand deux appareils chargent une page en même temps.
- **Trois protections, toutes posées en base** — unicité sur `participation`, unicité sur `tirage`, vérification du statut avant transition sur `mission`. Détail : annexe § 4.
- **File d'événements** : le rattrapage dépose les événements produits dans une file en session ; tant qu'elle n'est pas vide, le routeur redirige vers l'écran `evenement`, qui en dépile un par affichage. Ordre : duo dissous, expiration, passage à zéro. L'annulation n'empile rien : la journée blanche s'affiche sur C1 « aucun jeu ».
- **Limite connue** : deux onglets peuvent afficher deux états différents du même écran ; la dernière écriture reste cohérente, l'affichage se corrige au rechargement.
- **Coût** : quatre requêtes indexées par chargement de page. À surveiller si l'accueil devient lent.
- **Règle** : cadrage § 6.1, § 6.7, § 8.3.

### 3.3 Tirage persistant et choix

- **Service** : `TirageService`.
- **Génération** : à la première demande du joueur dans la journée, jamais avant. Les trois défis sont écrits immédiatement dans `tirage_proposition` ; toute lecture ultérieure relit ces lignes. Sans cette persistance, un rechargement permettrait de retirer jusqu'à obtenir un défi facile.
- **Réservoir** : défis jamais reçus par le destinataire (seule une mission révélée compte comme reçue), sans doublon entre les trois, en excluant ceux proposés et non choisis depuis moins de trois jours. Sous trois défis disponibles, le cycle du destinataire repart à zéro.
- **Choix** : crée la mission, qui pointe le tirage (`mission.tirage_id`) : c'est elle qui porte le défi retenu et l'instant du choix. Accepté seulement avant la bascule ; l'unicité de `mission.tirage_id` empêche un second choix.
- **Choix manquant à 12 h** : aucun défi n'est tiré à la place du joueur qui n'a pas choisi ; la mission de l'autre, jamais révélée, est annulée par le rattrapage (§ 3.4). Son défi n'est pas compté comme reçu ni soumis aux trois jours : il peut revenir dès le lendemain. Remplace le défi aléatoire (cadrage V2.18).
- **Idempotence** : l'unicité `(emetteur_id, date_jour)` empêche le double jeu de propositions.
- **Règle** : cadrage § 4.2, § 4.6, § 6.2.

### 3.4 Cycle de vie d'une mission

- **Service** : `MissionService` ; statuts dans l'énumération `StatutMission`. Transitions : annexe § 3.
- **Révélation** : calculée au rattrapage, jamais à l'affichage, dès que les deux joueurs ont choisi ; aucun repli à 12 h.
- **Annulation** : à partir de 12 h, le rattrapage passe une mission encore `attribue_non_revele` à `annule`, statut terminal. Aucun appel aux points de vie.
- **Découverte** : horodatée au premier affichage de C3 par le destinataire ; l'état 5 de C1 annonce seulement un défi en attente. Sa nullité à l'expiration déclenche la variante « jamais découvert » de D1.
- **Validation** : vérifier que la mission n'est pas déjà validée avant d'écrire — cas de la double validation depuis deux appareils.
- **Expiration** : à minuit, par le rattrapage, avec perte de points de vie.
- **Règle** : cadrage § 4.1, § 4.2, § 4.3, § 7.

### 3.5 Points de vie

- **Service** : `PointsDeVieService`, seul autorisé à faire écrire la colonne `pv` (via `JoueurDepot`).
- **Barème** : tableau du cadrage § 4.4. Une seule constante de pénalité vit dans le module, tenue à jour depuis ce tableau.
- **Appel** : depuis l'expiration d'une mission, jamais ailleurs. La journée blanche et l'annulation n'appellent rien.
- **Passage à zéro** : au lot 1, le compteur remonte immédiatement à 5 et l'événement D5 est empilé ; au lot 2, le gage se déclenche en plus.
- **Écriture** : dans la transaction déjà ouverte par le rattrapage, sur une ligne verrouillée (§ 3.2).
- **Règle** : cadrage § 4.4, § 4.5.

### 3.6 Compte, session et appairage

- **Services** : `CompteService`, `AppairageService`.
- **Mot de passe** : `password_hash` au stockage (`PASSWORD_ARGON2ID` imposé, sans repli sur l'algorithme par défaut ni limite de 72 octets : disponible sur Azrael et sur WAMP, vérifié le 16/10, #10), `password_verify` à la vérification. Avant l'un comme l'autre, le mot de passe est normalisé en NFC, comme l'identifiant et le pseudo, par une seule fonction privée de `CompteService` qui refuse un texte non UTF-8 (`Normalizer::normalize`, extension `intl`, active sur Azrael en PHP 8.2.30 et sur WAMP en PHP 8.2.29) : un « é » peut être encodé différemment selon l'appareil, et sans normalisation un compte créé sur un téléphone ne s'ouvrirait plus sur un autre (NIST SP 800-63B rév. 4, § 3.1.1.2). Règles de longueur, de composition, de liste noire, d'identifiant et de pseudo : cadrage § 6.6, contrôlées dans `CompteService` ; A2 en rappelle une ligne courte sous chaque champ et les critères du mot de passe en ligne, séparés par des barres obliques, au-dessus du sien, le détail n'étant nommé que par les erreurs.
- **Session** : identifiant régénéré à la connexion ; la session ne porte que l'identifiant du joueur et la file d'événements, jamais l'état de jeu.
- **Déconnexion** : route `deconnexion`, sans vue, acceptée uniquement en `POST` avec jeton CSRF ; elle détruit la session puis redirige vers A1. Dans F1, le bouton de déconnexion est donc un formulaire. Raison : une requête `GET` ne doit rien modifier côté serveur ; sinon un préchargement de lien, un aperçu de messagerie ou une image piégée sur un autre site pourrait déconnecter le joueur à son insu. Une seule règle, sans exception : toute action passe par `POST` et CSRF.
- **Code d'invitation** : à usage unique, 60 minutes, régénérable — la régénération écrase l'ancien code, ce qui l'invalide. Il est créé au premier affichage de B1 (initialisation idempotente : le seul écrit d'un GET, qui n'est pas une action du joueur). Il vit dans `joueur` (`code_invitation`, `date_expiration_code`), la ligne `duo` n'étant créée qu'à la formation ([ADR-0002](../docs/adr/0002-code-invitation-dans-joueur.md)). Huit caractères parmi `ABCDEFGHJKLMNPQRSTUVWXYZ23456789`, tirés par `random_bytes` ; une collision sur la clé unique relance le tirage. La saisie est normalisée (NFC, séparateurs retirés, majuscules) avant toute recherche.
- **Code conservé** : un code reçu avant authentification est gardé en session, tel que reçu, et prérempli en B1 après inscription ou connexion. Le joueur le valide d'un clic, avec les mêmes règles et la même limite que toute saisie : aucun duo ne se forme sans ce geste.
- **Étape d'accès** : `AppairageService` donne l'étape d'un joueur parmi quatre : sans duo (`duo_id` nul) ; onboarding à faire (son `onboarding_vu` vaut 0) ; attente du partenaire (le sien vaut 1, celui du partenaire 0) ; accès au jeu (les deux valent 1). C'est la règle unique que le routeur, A3 et B1 appliquent. Elle ne touche pas `joueur.duo_id` : « en duo » pour le routeur veut toujours dire duo présent, l'étape vient en plus.
- **Aiguillage après authentification** : en duo vers l'étape correspondante (B2 si onboarding à faire ou attente, sinon C1), sans duo vers B1 (code conservé prérempli). Après la saisie d'un code valide en B1 : vers B2.
- **Vérification au chargement** : B1 contrôle à chaque chargement si le duo s'est formé entre-temps ; un joueur en duo avec l'étape « onboarding à faire » ou « attente » est renvoyé vers B2 ; avec l'étape « accès au jeu », vers C1, sauf à l'arrivée par un lien d'invitation (variante « déjà en duo », réservée à ce cas et à cette étape). La variante d'attente de B2 (`&etape=attente`) est vérifiée de la même façon à chaque chargement.
- **Précondition du routeur** : tant que l'étape n'est pas « accès au jeu », C1, C2 et C3 renvoient vers B2. Restent accessibles hors verrou : quitter-duo (F2), profil, règles (B3), événement, suppression de compte. B2 et sa variante masquent la barre basse (cadrage § 8.5), tout comme F1 tant que le duo n'est pas activé.
- **Terminer l'onboarding** : une opération de `AppairageService` met `onboarding_vu` à 1 pour le joueur ; si le partenaire l'a déjà, elle pose `duo.date_activation` avec `$maintenant`, dans la même transaction. Idempotente (deux appareils). « Passer » et le bouton du dernier écran appellent la même opération, en `POST` avec jeton CSRF ; les passages d'un écran à l'autre sont des liens `GET` (`&etape=`). Étape absente ou invalide : première règle ; au-delà de la dernière : C1. Les textes des trois règles ont une source unique partagée avec B3 (liste en B3, pas à pas en B2). B3 reçoit l'écran d'origine en paramètre, contrôlé contre une liste fermée, avec l'étape si l'origine est B2.
- **Formation du duo** : une transaction de `AppairageService`. Les deux `joueur` sont verrouillés dans l'ordre des `id`, puis l'état est revérifié (aucun des deux en duo, code inchangé et non expiré) avant de créer le `duo` (`date_activation` nulle) et de rattacher les deux joueurs ; les codes sont remis à nul et `onboarding_vu` à 0 pour les deux joueurs, sous le même verrou. Un refus ne modifie rien ; l'échec est enregistré une fois la transaction terminée.
- **Cas d'erreur à couvrir** : attente en cours (pas compté), propre code, code expiré, code pas valable (faux, régénéré ou dont le propriétaire est déjà en duo : non distingués, `TODO(simplif)` en code), texte sans forme de code (pas compté), joueur déjà en duo (pas compté). Règle de comptage : cadrage § 6.6.
- **Dissolution et suppression** : effets sur les données en annexe § 6 ; règles en cadrage § 10.

### 3.7 Sécurité

- **Classes** : `noyau/Securite.php` pour le jeton CSRF (renouvelé à la connexion et à l'inscription) et l'expiration de la session après 2 h d'inactivité ; `LimiteTentativesService` et `TentativeDepot` pour la limitation des tentatives, partagée par `CompteService` et `AppairageService` : chaque essai est écrit avant d'être vérifié, et libéré s'il réussit ; seuls comptent les essais écrits plus tôt, donc des requêtes simultanées ne dépassent pas 5, qui demande du SQL et vit donc dans le modèle (§ 2.4).
- **CSRF** : un jeton par session, vérifié par le routeur sur toute requête `POST`, déconnexion comprise ; échec vers G1.
- **Injection SQL** : requêtes préparées exclusivement.
- **Injection HTML** : échappement systématique des textes libres à la sortie — pseudos et gages.
- **Limitation des tentatives** : au-delà de cinq échecs sur la connexion ou la saisie d'un code, un délai s'applique. Comptage en base (table `tentative`), par identifiant et par session ; session et adresse IP n'y figurent qu'en HMAC-SHA256 calculé avec `CLE_SECRETE_TENTATIVES` (§ 6.1), car un SHA-256 nu d'IPv4 se retrouve en recalculant les quatre milliards d'adresses ; seuil, fenêtre et durée : cadrage § 6.6. Les échecs sont datés avec `$maintenant` (§ 3.8), ce qui rend le délai testable.
- **Session** : cookie `Secure`, `HttpOnly`, `SameSite=Lax`. `Secure` est posé sans condition sauf sur un poste de développement (`Securite::estLocal` : `localhost`, `127.0.0.1`, `[::1]`, `*.local`, `*.test`), où WAMP sert en HTTP et perdrait la session ; il ne dépend donc pas de `$_SERVER['HTTPS']`, vide derrière un relais. Vérifié sur Azrael (HTTPS terminé par Apache) : les trois attributs sont présents (#32).
- **HSTS** : `Strict-Transport-Security: max-age=31536000`, sans `includeSubDomains` (le domaine d'Azrael est partagé), envoyé par `Securite::entetes` seulement en HTTPS hors poste de développement.
- **Hors périmètre, à écrire dans le dossier** : pas de double authentification, pas de journalisation des accès, pas de politique de sécurité de contenu.
- **Règle** : cadrage § 6.6.

### 3.8 Horloge et simulation du temps

Réponse à la remarque n° 5 de l'enseignant (07/10/2026) : comment effectuer ou simuler la gestion du temps au lot 1 ; reprise avec les retours du 17/12 (spec #165, [ADR-0005](../docs/adr/0005-horloge-de-demonstration.md)).

- **Une seule lecture de l'horloge** : `public/index.php` crée `$maintenant` (heure du serveur, fuseau `Europe/Paris`) au début de chaque requête, puis le transmet au routeur et aux services (§ 2.4). Aucun autre fichier ne lit l'heure.
- **Horloge de démonstration** : si la constante `HORLOGE_DEMONSTRATION` de `config/config.php` vaut `true`, `index.php` fait passer l'heure réelle par `HorlogeDemonstrationService::heureDuJeu`, qui lui ajoute l'écart en secondes enregistré dans la table d'une ligne `horloge_demonstration` (heure réelle s'il n'y en a pas). L'heure simulée avance donc avec l'heure réelle et vaut pour tout le serveur, les deux téléphones d'un duo compris. `false` en fonctionnement normal : l'écart en base est ignoré, sans être effacé, et G2 répond comme un écran inconnu. Constante absente d'un `config.php` antérieur : démonstration désactivée.
- **G2 Horloge de démonstration** (`?ecran=horloge`, public, seulement démonstration active) : l'heure simulée en texte et trois boutons, « 11 h 59 », « 23 h 59 », « Lendemain 9 h ». Le `POST` (jeton CSRF) envoie l'un des trois cas de `MomentDemonstration`, jamais une heure ; toute autre valeur est refusée. `HorlogeDemonstrationService::regler` reçoit le moment choisi et l'heure réelle, que le routeur transmet au contrôleur de G2 en troisième argument du constructeur (les autres contrôleurs l'ignorent). Il en tire l'heure du jeu (`heureDuJeu`) et vise la prochaine 11 h 59 ou 23 h 59 strictement après elle, ou 9 h 00 du jour qui suit la date simulée, par le calendrier (`setTime`, `modify('tomorrow')`), en heure de Paris. Il enregistre le nouvel écart (cible moins heure réelle) et l'heure réelle du réglage. La cible est toujours après l'heure du jeu : **le temps n'avance que vers l'avant**, aucun fait enregistré n'est daté « du futur » par un retour en arrière. Fin de démonstration : `HORLOGE_DEMONSTRATION = false`, puis suppression des comptes de la démo (F3), dont les faits restent datés de l'heure simulée.
- **Inactivité de la session** : mesurée en heure réelle (`index.php` la transmet au routeur avec l'heure du jeu), pour qu'un réglage qui avance l'heure du jeu de plusieurs heures ne déconnecte pas les joueurs de la démo.
- **Réglage local des scripts** : `scripts/servir.sh --decalage '<modify>'` (vérification d'un écran, recette à `09:00` et `14:00`) pose la constante `HORLOGE_SERVEUR_LOCAL` avant `config.php`, par `auto_prepend_file`. Elle prime sur l'écart en base, ferme G2 et n'existe jamais sur Azrael. `scripts/servir.sh --demo` active au contraire la démonstration pour ce seul serveur, sans écrire dans `config.php` : il pose `HORLOGE_DEMONSTRATION_LOCALE`, que `index.php` lit comme `HORLOGE_DEMONSTRATION = true` (une constante dédiée, parce que `config.php` définit souvent déjà `HORLOGE_DEMONSTRATION`) ; G2 s'ouvre et l'heure du jeu suit l'écart en base ; c'est le troisième passage de la recette (`demonstration`, G2). L'ancien décalage écrit dans `config.php` (`HORLOGE_DECALAGE`) n'existe plus.
- **Signalement** : quand l'heure du jeu n'est pas l'heure réelle (démonstration active ou réglage local), `pied.php` affiche une mention visible `[TEXTE À RÉDIGER : horloge de démonstration active]` suivie de l'heure simulée au format de G2 (« jeudi 17/12 à 23 h 59 », fonction `jourEtHeure` de `Vue.php`, seul endroit où il se calcule), pour qu'une démonstration ne soit jamais confondue avec l'heure réelle. `index.php` la transmet par `Vue::signalerHeureSimulee`. Démonstration active, la mention est un lien vers G2, le seul de l'application : aucun menu ne montre G2.
- **Horodatages en base** : écrits à partir de `$maintenant`, jamais par `NOW()` ni `CURRENT_TIMESTAMP` en SQL ; sinon le décalage ne s'appliquerait qu'à moitié.
- **Échéance affichée** : le serveur écrit en texte statique l'heure limite et le temps restant calculés depuis `$maintenant` ; `echeance.js` ne fait que décompter à partir de cette durée, sans jamais lire l'heure du téléphone pour décider de quoi que ce soit (§ 4.3).
- **Tests** : chaque test construit le `$maintenant` de son choix (11 h 59, puis 12 h 01 ; 23 h 59, puis 00 h 01 ; jour du changement d'heure) et le passe au service testé. Aucun mécanisme spécial n'est nécessaire (§ 6.4). `HorlogeDemonstrationServiceTest` couvre les trois moments, l'ordre des réglages et les deux changements d'heure ; `RouteurTest`, G2 fermée hors démonstration, le refus d'un réglage sans jeton et un `GET` porteur d'un moment qui ne règle rien.
- **Complément** : le jeu de démonstration (§ 6.5) fournit un historique déjà daté, pour les cas qu'on ne veut pas rejouer en direct.
- **Règle** : cadrage § 4.2, § 6.3.

---

## 4. Interface

### 4.1 Gabarits et fragments

- **Une vue d'écran = un gabarit d'en-tête, un contenu, un gabarit de pied.** Aucun HTML dupliqué entre deux écrans.
- **`entete.php`** — ouverture du document, `lang="fr"`, méta `viewport`, feuilles de style, titre passé en variable.
- **`navigation.php`** — barre basse en pictogrammes, libellé de chaque onglet en texte masqué ; onglets Accueil et Profil (actif sur F1 quand le duo est activé) ; Gages et Historique affichés indisponibles, sans lien, jusqu'au lot 2 (liste finale des onglets : cadrage § 8.5) ; incluse seulement par les écrans qui la portent, jamais sur les sous-écrans focalisés ni sur les événements.
- **`pied.php`** — fermeture du document, scripts en fin de corps, mention d'horloge de démonstration et heure simulée quand elle est active (§ 3.8).
- Les textes d'interface sont rédigés en S6 et remplacent les textes d'attente ; ils ne sont pas improvisés dans le code. Cadrage § 8.3.

### 4.2 Composants partagés

Les quatre composants isolés au zonage Figma, et les briques portées par plusieurs écrans, ont chacun une vue unique dans `vues/composants/`. Modifier le composant, jamais une copie.

- **`socle-c1.php`** — deux colonnes symétriques (initiales, pseudo en `texte-ajuste` dessous, jauge de PV, statut), élément commun sous elles, zone d'action pleine largeur. Reçoit l'état en paramètre : les six états de l'accueil et le cas « aucun jeu » sont des variantes du même socle.
- **`carte-defi.php`** — titre, description, catégorie, statut. Utilisé par C1, C2 et C3.
- **`panneau-confirmation.php`** — panneau bas générique : question, confirmation, annulation. Porte « pas aujourd'hui », « défi réalisé », et au lot 2 la contestation. Exceptions F2 et F3, écrans dédiés exigés par le cadrage § 10.
- **`bloc-evenement.php`** — gabarit de D1, D3, D5 : étiquette datée (D1), illustration (D3, D5), titre, texte, jauge en rappel (D1, D5), action unique ; modificateur `--expire`, `--zero` ou `--dissous`. F2, F3 et G1 portent la même section en mélange BEM (`--irreversible`, `--erreur`), sans le composant.
- **`jauge-pv.php`** et **`initiales.php`** — briques de C1 ; la jauge est reprise par D1 et D5 (`bloc-evenement.php`), les initiales par B1, B2 et F1 (`carte-duo.php`) : un cœur SVG `aria-hidden` par `Joueur::PV_DEPART`, le perdu en creux, chiffre en texte ; initiale du pseudo en bulle `aria-hidden` à côté du pseudo écrit. Classes de variante et de section reçues en paramètre (`$classesJauge`, `$classesInitiales`).
- **`carte-duo.php`** — B1 (déjà en duo), B2 (attente), F1 : deux `initiales` face à face et « Tu es en duo avec {pseudo} » en `texte-ajuste` (police de texte : taille fixe, passage à la ligne, sous les bulles si elle n'y tient pas). Reçoit `$pseudoDuo` et `$partenaireDuo` (null : sans initiale du partenaire).

### 4.3 JavaScript du lot 1

Trois fichiers, sans dépendance. L'application reste utilisable sans eux.

- **`eventail.js`** — anime les trois cartes face cachée. Toucher une carte la sort du lot et la révèle ; toucher une autre carte remplace la première.
  - **Sans JavaScript** : les trois cartes sont trois boutons de formulaire empilés ; le choix passe par un `POST`.
  - **Mouvement réduit** : la carte s'affiche directement, sans animation.
- **`echeance.js`** — affiche le temps restant avant minuit.
  - L'échéance est **toujours écrite en texte statique** dans le HTML, calculée par le serveur ; le script ne fait que l'enrichir, en décomptant à partir de la durée restante fournie par le serveur (§ 3.8).
  - La zone n'est pas une région dynamique : pas d'annonce répétée aux technologies d'assistance.
  - Mise à jour au changement de minute, jamais à la seconde ; à zéro, texte figé sans rechargement (le rattrapage est serveur). Seulement sur C3 en cours.
  - **Mouvement réduit** : le script ne fait rien, le texte du serveur reste.
- **`mot-de-passe.js`** — bouton œil dans les champs mot de passe de A2 et A3 : un toucher affiche la saisie, un second la masque.
  - Vrai bouton (`type="button"`) au nom qui change (« Afficher le mot de passe » / « Masquer le mot de passe »), `aria-pressed`, dessin `aria-hidden`, cible de 44 px (cadrage § 9).
  - Le champ repasse en masqué à l'envoi du formulaire et au départ de la page (`pagehide`) : un champ texte resterait en clair dans l'historique de saisie, ou serait restauré tel quel par le navigateur. Son `autocomplete` ne change pas.
  - **Sans JavaScript** : pas de bouton, le champ reste masqué. F5 (lot 3) reprendra le même script.
  - **Critères du mot de passe (A2)** : chaque critère de la liste `criteres-mdp` se coche à chaque frappe, avec les tests de `CompteService` (longueur en points de code après NFC, bornes lues dans la page). L'état est un dessin `aria-hidden` et un texte masqué (« fait » / « manquant ») ; pas de région dynamique, comme pour `echeance.js`. Sans JavaScript, les critères restent en texte, sans coche.

### 4.4 Accessibilité

Exigences et niveau visé : cadrage § 9. Traductions techniques qui n'en découlent pas d'elles-mêmes :

- Un seul `main` par page, `nav` pour la barre basse, titres sans saut de niveau.
- Erreurs de formulaire rendues en texte à côté du champ concerné.
- Cartes de l'éventail exposées comme boutons dans l'ordre du document, partie visible d'au moins 44 px.
- Unités relatives partout, pour rester utilisable à 200 %.

### 4.5 Feuilles de style

- **`base.css`** — réinitialisation, jetons du design system (variables sous le code syntax Web de leur variable Figma, § 2.4), `@font-face` des polices de `polices/`, contour de focus. Seule feuille où une couleur s'écrit en valeur brute.
- **`composants.css`** — les quatre composants partagés, navigation, boutons, champs.
- **`ecrans.css`** — ce qui ne sert qu'à un écran. Doit rester le plus petit des trois ; s'il grossit, c'est qu'un composant manque.
- Mobile d'abord : les requêtes de média n'ajoutent que l'adaptation grand écran.
- **Texte ajusté à sa boîte** (classe `texte-ajuste`, spec #160) — un texte en police d'affiche prend la plus grande taille qui tient sur une ligne, sans dépasser celle de la maquette, au lieu d'être coupé par « … ». La vue écrit le nombre de caractères visibles dans l'attribut `style` (`style="--longueur: <?= longueurVisible($pseudo) ?>"`, fonction de `noyau/Vue.php`, en graphèmes : un émoji composé compte pour un ; repli sur les points de code sans l'extension `intl`) ; la feuille calcule `max(plancher, min(maquette, 100cqi / (--longueur × --chasse)))`, le parent devenant conteneur (`container-type: inline-size`) pour que `cqi` mesure sa largeur. La chasse est la largeur d'une lettre rapportée à la taille, un jeton par police dans `base.css`, mesurée dans Chrome sur « W » et « M » (pire cas) : un texte ordinaire est donc un peu plus petit qu'il ne pourrait. Au plancher (`--taille-ajuste-min`, `--taille-5` par défaut), le texte passe sur quatre lignes au plus, puis « … » (décision du binôme du 08/12 : 30 émojis tiennent ainsi à 390 px) ; il reste entier dans le HTML pour le lecteur d'écran (cadrage § 9). Choisi contre une mesure en JavaScript (exacte, mais coupée sans script, § 4.3) et contre des paliers calculés par le serveur (trop grossiers). Les quatre paramètres (`--longueur`, `--chasse`, `--taille-ajuste-max`, `--taille-ajuste-min`) ont leur valeur par défaut sur `:where(.texte-ajuste)` dans `composants.css`, pas dans `base.css` : ce ne sont pas des jetons (§ 2.4), et la spécificité nulle laisse gagner la valeur d'un composant quel que soit l'ordre ; un composant les pose donc sur l'élément qui porte la classe (bloc d'événement : sur le `span`), car posés sur un parent ils seraient masqués par ces défauts. Un nouveau texte : la classe, `--longueur` dans la vue, et dans son bloc `--taille-ajuste-max` (sa taille de maquette), `--chasse` si sa police n'est pas Big Shoulders, et `--taille-ajuste-min` si sa boîte est étroite (pseudo de C1 : `--taille-3`, sur toute la largeur de sa colonne). `cqi` mesure le parent, pas la boîte du texte : le texte doit en occuper toute la largeur. Un titre de plusieurs mots (défi, règle, événement, accroche, attente de B2, en-tête de G2) passe à la ligne aux espaces : sa `--longueur` est celle de son mot le plus long (`longueurMot()`, même fichier, coupure aux espaces et après un trait d'union), pour qu'aucun mot ne soit cassé en plein milieu avant le plancher. Le code d'invitation, en tuiles, passe sur deux lignes (« XXXX- » puis « XXXX »), chacune ajustée sur cinq caractères : il garde sa taille de maquette (`--taille-7`) à 390 px et rétrécit à 200 %. Il prend la chasse d'une tuile et de son écart (jeton `--chasse-code-invitation`, 1,1, mesurée sur « WWWW- » ; marge intérieure et écart en em pour qu'elle vaille à toute taille) et un plancher à `--taille-4`. Le titre d'en-tête de G2 (« Horloge de démonstration »), en police de texte (`--chasse-texte`), va de `--taille-5` à `--taille-4` : « démonstration » débordait de 49 px à 200 %. Les tuiles sont cachées au lecteur d'écran et ne se sélectionnent pas : lecture et copie donnent le code entier, d'un seul tenant, par le texte masqué (cadrage § 9). La recette (`scripts/recette.sh`) mesure chacun de ces textes : écart s'il déborde, s'il est abrégé à 390 px, ou s'il casse un mot sur deux lignes sans être à son plancher.
- Contrôlé par `scripts/verifier.sh` : couleur brute hors de `base.css`, `var(--x)` défini ni dans `base.css` ni dans un bloc `:where(…)` de `composants.css` (paramètres d'une classe utilitaire), URL `http` dans une feuille, `ecrans.css` plus gros qu'une des deux autres.

---

## 5. Lots

Manifeste des fichiers à produire. Chemins relatifs à `app/` sauf `sql/` et `tests/`. Périmètre fonctionnel : cadrage § 11. Répartition A / B : cadrage § 2. Chaque élément devient un ou plusieurs tickets GitHub, qui citent le code d'écran et le parcours couverts.

### 5.1 Lot 1 — duo et défi du jour

**Socle** _(commun)_

- [x] `sql/schema.sql` — schéma complet, conforme à l'annexe (validé en S8) _(toutes les tables du lot 1, celles de la journée de jeu comprises ; la table `gage` arrive avec le lot 2)_
- [x] `sql/defis.sql` — d'abord un jeu **provisoire** d'environ quinze défis en quatre catégories, marqué comme tel en en-tête ; remplacé par la bibliothèque des 50 défis rédigée selon le cadrage § 8.4 _(cinquante défis en quatre catégories avec la spec #122 ; numéros 16 à 50 en premier jet, à valider par le binôme)_
- [x] `public/index.php` — contrôleur frontal
- [x] `noyau/amorce.php`, `noyau/Routeur.php` — autoloader, session, fuseau, table de routage, préconditions, appel du rattrapage _(rattrapage branché avec la spec #59)_
- [x] `noyau/Bdd.php`, `config/config.exemple.php` — connexion PDO et configuration
- [x] `noyau/Securite.php` — jeton CSRF
- [x] `noyau/Vue.php` — rendu et échappement de sortie
- [x] `vues/gabarits/entete.php`, `pied.php`, `navigation.php` _(`navigation.php` en pictos : Accueil et Profil actifs, Gages et Historique indisponibles au lot 1)_
- [x] `public/styles/base.css`, `composants.css`, `ecrans.css` _(design system reporté avec la spec #139, polices dans `public/polices/`, illustrations dans `public/medias/` ; recette des 28 cadres avec #145)_
- [x] `sql/reinitialiser.php` — reconstruction d'une base locale en une commande (§ 6.3)
- [x] `tests/` — tests PHPUnit de la couche modèle (§ 6.4)

**Compte et duo** _(A)_

- [x] Entités `Joueur`, `Duo`, `RefusCode` · dépôts `JoueurDepot`, `DuoDepot`, `TentativeDepot`
- [x] `CompteService` — inscription, connexion
- [x] `AppairageService` — code d'invitation, formation · `LimiteTentativesService` · dissolution du duo (`dissoudre`, F2) : elle pose `joueur.dissolution_a_signaler` sur le partenaire, que D3 lira · suppression de compte (`supprimerCompte`, F3) : elle réutilise `dissoudre`, d'où sa place ici plutôt que dans `CompteService`
- [x] A1 `BienvenueControleur` + `vues/ecrans/a1-bienvenue.php` — et variante invitation
- [x] A3 `ConnexionControleur` (et déconnexion) — **écran de référence**, écrit en premier et annoté étape par étape (§ 2.4)
- [x] A2 `InscriptionControleur` + `vues/ecrans/a2-inscription.php`
- [x] A4 `LegalControleur` — vue unique, page en `&page=mentions|confidentialite|conditions` _(livré avec la spec #120 ; mentions manquantes demandées à l'université, ticket #127)_
- [x] B1 `SalleAttenteControleur` — et cas « déjà en duo »
- [x] B2 `OnboardingControleur` — trois règles, une par écran, étape en `&etape=` ; variante d'attente (`&etape=attente`) ; précondition du routeur sur C1, C2, C3 · B3 `ReglesControleur` (retour vers l'écran d'origine)
- [x] F1 `ProfilControleur` — et cas « duo sans accès au jeu » et « sans duo » _(livré avec la spec #104)_
- [x] F2 `QuitterDuoControleur`
- [x] F3 `SupprimerCompteControleur`

**Journée de jeu** _(B)_

- [x] Entités `Participation`, `Defi`, `Tirage`, `Mission` · énumérations `StatutMission`, `Reponse`
- [x] Dépôts `ParticipationDepot`, `DefiDepot`, `TirageDepot`, `MissionDepot`
- [x] `JourneeService` — bornes, participation
- [x] `TirageService` — tirage persistant, choix _(livré avec la spec #58)_
- [x] `MissionService` — découverte, validation, expiration _(découverte et validation livrées avec #76, expiration avec #78)_
- [x] `PointsDeVieService` — pertes, plancher et passage à zéro _(passage à zéro et D5 livrés avec #79)_
- [x] `RattrapageService` — calculs paresseux (révélation, annulation, expiration) et file d'événements _(D3, révélation, annulation, expiration avec D1, et D5 avec #79)_
- [x] `vues/composants/socle-c1.php` — colonnes _(A)_, zone d'action _(B)_ _(états 1 à 6, variante « défi réalisé », journées blanches et premier jour demain ; rien à afficher après expiration : la mission échoit à minuit, quand C1 a changé de journée, voir le `TODO(simplif)` de `JourneeService`)_
- [x] `vues/composants/carte-defi.php`, `panneau-confirmation.php` _(le statut du défi reçu est écrit par la vue de C3, hors de la carte)_
- [x] C1 `AccueilControleur` — six états et cas « aucun jeu aujourd'hui » (dont la variante « un des deux n'a pas choisi ») _(états 1 à 6, variante « défi réalisé », journées blanches et premier jour demain)_
- [x] C2 `TirageControleur` · C3 `DefiRecuControleur` _(C2 livré avec la spec #58, C3 avec #76)_
- [x] `public/scripts/eventail.js`, `echeance.js` _(`eventail.js` livré avec C2, `echeance.js` avec la spec #122)_

**Événements et erreurs** _(B, sauf D3)_

- [x] `vues/composants/bloc-evenement.php` _(illustrations de D3, D5 et G1 avec la spec #139)_
- [x] D1, D3, D5 `EvenementControleur` _(D5 livré avec #79)_
- [x] G1 `ErreurControleur` — page introuvable et erreur serveur _(403, 404, 405 et 500, page seule avec son code HTTP, livrés avec la spec #122)_

**Exploitation** _(commun)_

- [x] `sql/demonstration.sql` — jeu de données reproductible (§ 6.5) _(attente de B2, D3 à la connexion et historique de Léa et Tom ajoutés avec la spec #122 ; un écran ajouté plus tard y ajoute son groupe)_
- [x] `debug.php` déposé à la racine du dossier Azrael _(mise en ligne du lot 1 le 07/12, #128)_

### Lot Retouches

Lot intercalé entre la refonte graphique et le lot 2 (glossaire) ; cases recochées par le ticket de clôture du lot, d'après les notes de spec.

- [ ] `sql/schema.sql` (table `horloge_demonstration`), `sql/evolution-2026-12-17.sql` reporté sur Azrael · `HorlogeDemonstrationDepot` · `HorlogeDemonstrationService` (`heureDuJeu`, `regler`) · énumération `MomentDemonstration` · `config.exemple.php` (`HORLOGE_DEMONSTRATION`) _(spec #165)_
- [ ] G2 `HorlogeDemonstrationControleur` + `vues/ecrans/g2-horloge-demonstration.php` · mention du pied de page en lien vers G2 _(spec #165)_

### 5.2 Lot 2 — gamification

- [ ] Entité `Gage`, `GageDepot`, `GageService` — déclenchement, rédaction, réalisation, contestation
- [ ] `ContestationService` — fenêtre de 24 h, effets sur les points de vie
- [ ] E1, E2, E3 `GagesControleur` · E4 `HistoriqueControleur`
- [ ] Extension d'`EvenementControleur` — D1+, D4, D5+, D6, D7
- [ ] Extension de `vues/composants/carte-defi.php` — lien discret de contestation, visible du seul émetteur
- [ ] Extension de `PointsDeVieService` — pénalité doublée, plafonnée à 2

### 5.3 Lot 3 — confort

- [ ] F4 `StatistiquesControleur` · F5 `ParametresControleur`
- [ ] Filtres par catégorie sur l'historique
- [ ] Avatars graphiques dans `public/medias/`

### 5.4 Lot 4

Non développé. Pistes en § 7, à reprendre en recul réflexif.

---

## 6. Exploitation

### 6.1 Installation

1. Copier le dossier `app/` dans `~mlorenzi/M2/app/` sur Azrael, par SFTP : le compte n'a pas d'accès SSH (courriel de l'enseignant du 12/10). Aucune installation de dépendances. `sql/` et `tests/` ne sont pas copiés.
2. Faire de `app/public/` la racine servie ; à défaut (cas d'Azrael), chaque dossier interne d'`app/` porte un `.htaccess` `Require all denied` et l'application se joint par `M2/app/public/` (ADR-0001). Les `.htaccess` sont pris en compte sur Azrael (même courriel).
3. Créer la base, puis charger `schema.sql` et `defis.sql` (§ 6.3), par l'onglet Importer de phpMyAdmin. Sur Azrael : base `weuxNN_XXX_quest_love` (`utf8mb4_unicode_ci`), distincte des autres bases du compte. **Ne jamais y charger `demonstration.sql`** : ses comptes de démonstration y deviendraient des comptes réels.
4. Copier `config/config.exemple.php` en `config/config.php` et y renseigner les identifiants de base ; laisser `HORLOGE_DEMONSTRATION` à `false` hors soutenance (§ 3.8). Ce fichier n'est jamais versionné et ne se dépose pas depuis le dépôt local, dont le `config.php` vise WAMP : le créer à part, puis le déposer dans `config/`. Sur Azrael, la base écoute sur `localhost:3307` : `BDD_HOTE = '127.0.0.1;port=3307'`. Le compte `weuxNN_XXX` est le seul fourni et phpMyAdmin n'y permet pas de créer d'utilisateur : l'application s'y connecte avec ces droits étendus. En local, créer un utilisateur à droits limités (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, pas de `DROP`) plutôt que `root` sans mot de passe. Garder les marqueurs `/*secret(*/…/*)*/` autour de `BDD_UTILISATEUR` et `BDD_MOT_DE_PASSE`, valeur et marqueurs sur une même ligne : `debug.php` lit `config.php` côté serveur, malgré le `.htaccess` de `config/`, et n'affiche alors que « …secret… ». Renseigner aussi `CLE_SECRETE_TENTATIVES`, entre les mêmes marqueurs, avec une valeur propre à Azrael, tirée en local par `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"` (le compte n'a pas de ligne de commande) : clé des empreintes HMAC de la table `tentative` (§ 3.7, modèle de données § 2). Vide ou absente, la première tentative de connexion échoue au lieu de hacher sans secret ; la changer ne fait que remettre à zéro les compteurs en cours.
5. Déposer `debug.php` à la racine du dossier.
6. Vérifier que l'heure du serveur et le fuseau `Europe/Paris` concordent : tout le modèle temporel en dépend.

### 6.2 Organisation Git

- Le travail est découpé en tickets GitHub Issues ; mode d'emploi : [`docs/guide-github-issues.md`](../docs/guide-github-issues.md).
- Une branche par ticket (`ticket-14-tirage`), puis une pull request vers `main` contenant `Closes #14`, relue par l'autre membre du binôme avant fusion.
- Répartition par écran, pas par couche : voir le manifeste § 5. Deux personnes ne modifient pas le même fichier en même temps.
- Fichiers communs (`noyau/`, `config/config.exemple.php`, styles, schéma) : modifiés d'un commun accord, dans un ticket dédié.
- Point de synchronisation hebdomadaire maintenu.
- Jamais de configuration ni de vidage de base dans le dépôt.

**Nommage des fichiers et des documents** :

- Noms de fichiers en minuscules, mots séparés par des tirets, **sans accent ni espace** (les accents cassent l'encodage entre systèmes ; ils restent obligatoires dans le contenu des documents).
- Contenu en français. Exceptions tolérées : termes métier sans équivalent (`lean-canvas`, `lo-fi`).
- Numérotation des dossiers (`01-`, `02-`…) pour forcer l'ordre de lecture. `00-` est réservé à la vue d'ensemble, lue en premier, et aux dossiers locaux non versionnés ; `99-` aux archives.
- Les fichiers `.json` sont les fichiers de travail générés par l'outil de conception (proto-personas, parcours utilisateur, Lean Canvas) ; les `.md` du même nom en sont la version lisible. Les deux se modifient ensemble.
- Pas de date dans le nom des documents vivants : git en assure le suivi. Date obligatoire en préfixe `AAAA-MM-JJ_` dès qu'un fichier part dans `99-archives/`.
- Version suffixée `-vNN` uniquement sur un document figé. Jamais `final`, `final2`, `vraiment-final`.

### 6.3 Bases de données : méthode

#### Principe

Il y a trois bases, mais **une seule est précieuse**.

| Base | Où | Sert à | Contenu | Peut être effacée ? |
|---|---|---|---|---|
| Base locale de Matteo | WAMP, son ordinateur | Développer et lancer les tests | Jeu de démonstration, modifié par l'usage et par les tests | Oui, à tout moment |
| Base locale de Sheyrel | WAMP, son ordinateur | Développer et lancer les tests | Idem | Oui, à tout moment |
| Base d'Azrael | Serveur de l'université | Intégration, couple témoin, démonstration | Données réelles dès l'arrivée du couple témoin | **Jamais une fois les vraies données arrivées** |

Chaque base locale sert **à la fois au développement et aux tests** : il n'y a pas de base de test séparée. Seule exception, un worktree (dossier de travail d'un agent) teste sur sa propre base `quest_love_<dossier>`, créée par `scripts/tester.sh`, pour que deux worktrees testés en même temps ne se vident pas l'un l'autre.

- **En développement**, on navigue dans l'application sur `localhost` (WAMP servant `app/public/`) ; la base contient le jeu de démonstration (§ 6.5) et ce qu'on y a ajouté en jouant.
- **Quand on lance les tests**, ils commencent par réinitialiser cette base pour partir d'un état connu (§ 6.4). Après les tests, `scripts/tester.sh` la réinitialise de nouveau : le jeu de démonstration est servi tel quel pour reprendre le développement.
- Une base locale n'est donc jamais un endroit où l'on garde quelque chose : tout ce qui compte est dans les fichiers `sql/`.

#### Source de vérité : le dossier `sql/`

Toutes les bases se construisent à partir des mêmes fichiers, chargés dans cet ordre :

1. **`schema.sql`** — supprime les tables existantes (`DROP TABLE IF EXISTS`) puis les recrée. C'est le seul endroit où une table est définie.
2. **`defis.sql`** — remplit la bibliothèque de défis.
3. **`demonstration.sql`** — ajoute le jeu de démonstration (§ 6.5). Jamais chargé sur Azrael : ses comptes de démonstration y seraient réels (§ 6.5).

**Règle unique** : on ne modifie jamais une base à la main (pas d'`ALTER TABLE` tapé dans phpMyAdmin). Toute modification passe par les fichiers `sql/`, est versionnée, puis rejouée sur chaque base.

#### Créer sa base locale (une fois)

1. Dans Git Bash : `bash scripts/installer-wamp.sh`. Le script guide l'installation de WAMP, met PHP 8.2 dans le PATH, crée la base vide `quest_love` (`utf8mb4_unicode_ci`) et le VirtualHost `quest-love.local` sur `app/public/`. PHP 8.5 de WAMP est à éviter : son extension Xdebug ne se charge pas. Le script l'ajoute au PATH utilisateur ; or un autre PHP présent dans le PATH système passe devant. Vérifier avec `where php` que le PHP de WAMP sort en premier, sinon le placer en tête du PATH système (droits administrateur).
2. Copier `app/config/config.exemple.php` en `app/config/config.php` et y renseigner les identifiants de WAMP (`root` sans mot de passe par défaut) et une `CLE_SECRETE_TENTATIVES` tirée par `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`, propre au poste (§ 6.1, étape 4).
3. En ligne de commande, depuis la racine du dépôt : `php sql/reinitialiser.php`.

#### Réinitialiser sa base locale (à volonté)

Une commande : `php sql/reinitialiser.php`. Le script lit `app/config/config.php`, puis exécute `schema.sql`, `defis.sql` et `demonstration.sql` dans l'ordre. Deux garde-fous :

- il ne s'exécute qu'en ligne de commande, jamais depuis le web ;
- il refuse de s'exécuter si l'hôte de la base n'est pas `localhost` ou `127.0.0.1` : une erreur de configuration ne peut donc jamais effacer la base d'Azrael.

Piège de WAMP : le cache d'opcodes d'Apache (`opcache.revalidate_freq=2`) ne relit un fichier PHP modifié, `config.php` compris, qu'au bout de 2 secondes. Un changement de `HORLOGE_DEMONSTRATION` testé immédiatement semble donc sans effet.

#### Faire évoluer le schéma

- **Avant la validation du schéma** (présentée à un checkpoint, repère S8 ; cadrage § 12) — on modifie `schema.sql` dans un ticket, on fusionne, et chacun relance `php sql/reinitialiser.php`. Azrael est reconstruite de la même façon (ci-dessous). Rien à conserver : les données ne sont que celles de démonstration.
- **Après la validation du schéma** — le schéma est validé et Azrael contiendra bientôt les données du couple témoin : on ne peut plus tout effacer. Toute évolution indispensable s'écrit dans un fichier daté `sql/evolution-AAAA-MM-JJ.sql` (les `ALTER` nécessaires), appliqué une fois à chaque base, **et** reportée dans `schema.sql` pour que les nouvelles installations naissent directement à jour. Une évolution de règle du jeu après S8 part en lot 4 (cadrage).

#### La base d'Azrael

- Sans accès SSH, `reinitialiser.php` ne peut pas tourner sur Azrael : on importe les fichiers `sql/`, dans l'ordre ci-dessus, avec phpMyAdmin, disponible sur Azrael (confirmé le 14/10).
- Jusqu'à la validation du schéma : reconstruite à chaque intégration si le schéma a changé.
- Dès qu'elle contient de vraies données (couple témoin) : uniquement des fichiers `evolution-*.sql`, chacun précédé d'un export de sauvegarde.

### 6.4 Tests

- **Outil** : PHPUnit, sous forme d'archive `phpunit.phar` téléchargée une fois et rangée **hors du dépôt**, sans Composer. Version 11, compatible avec PHP 8.2 (11.5.57 vérifiée le 15/10). `phpunit.xml`, à la racine, charge l'amorce des tests. Accord de l'enseignant : courriel du 12/10.
- **Périmètre** : la couche modèle (entités, dépôts, services). Les contrôleurs et les vues ne sont pas testés automatiquement : leur vérification passe par la recette (§ 6.6).
- **Où** : sur la base locale de chacun (§ 6.3), et en CI sur une base MySQL éphémère à chaque pull request (job `tests` de `.github/workflows/verifications.yml`). Le dossier `tests/` est versionné mais jamais déployé sur Azrael ; l'enseignant le consulte dans le dépôt GitHub, auquel il a accès (confirmé le 14/10).
- **Lancement** : `bash scripts/tester.sh` depuis la racine du dépôt. Le script compare les noms des constantes de `config.php` (dossier principal) à ceux de `config.exemple.php`, sans afficher de valeur, et avertit de chaque écart dans un sens ou dans l'autre ; il copie `config.php` depuis le dossier principal si un worktree n'en a pas, lit le chemin du phar dans la variable `PHPUNIT_PHAR` (ou une commande `phpunit` du PATH), démarre au besoin le service MySQL de WAMP, donne à un worktree sa propre base (§ 6.3), lance PHPUnit, puis recharge la base (jeu de démonstration compris). Équivalent à la main : `php chemin/vers/phpunit.phar tests/`.
- **État de départ** : le fichier d'amorce des tests réinitialise la base (mêmes fichiers, mêmes garde-fous qu'au § 6.3), puis chaque classe de test repart d'une base réinitialisée.
- **L'heure** : chaque test passe aux services le `$maintenant` de son choix (§ 3.8).
- **Nommage** : un test cite l'écran et le parcours couverts (`AGENTS.md`).
- **Tests prioritaires** — ceux de la recette technique (§ 6.6) : double pénalité depuis deux sessions, refus d'un choix après 12 h, expiration après minuit, passage à zéro, annulation à 12 h d'une mission non révélée sans perte de PV.

### 6.5 Jeu de données de démonstration

`sql/demonstration.sql`, rechargeable en une commande (§ 6.3), **en local seulement : il ne se charge jamais sur Azrael**, où ses comptes seraient réels. Avec l'horloge de démonstration ou le réglage local de `servir.sh` (§ 3.8), c'est ce qui permet de démontrer l'expiration sans attendre minuit. Doit contenir :

- un duo formé, avec quelques jours d'historique (Léa et Tom : missions validées et expirées les trois jours précédents ; les défis reçus ne reviennent pas au tirage) ;
- un duo formé dont un seul joueur a fini l'onboarding (Chloé voit l'attente de B2 et F1 « duo sans accès au jeu », Enzo l'onboarding) ;
- un joueur sans duo dont la dissolution est à signaler (Marc lit D3 à la connexion) ;
- une mission expirée, `date_decouverte` nulle, pour la variante « jamais découvert » ;
- une journée blanche par refus et une par choix manquant (mission annulée) ; la seconde (duo 8, Jade et Owen) ne se montre qu'après 12 h ou avec une heure de démonstration (§ 3.8) : avant, Jade lit l'état 4 et Owen l'état 3 ;
- un joueur à 1 point de vie, pour atteindre D5 en une action ;
- un duo aux pseudos les plus larges (30 « W » et 30 émojis, identifiant de 30 « m »), pour la recette des textes ajustés (§ 4.5) ;
- un duo formé non activé dont le partenaire qui n'a pas fini l'onboarding a un pseudo de 30 « M » (Mila voit l'attente de B2), pour la même recette ;
- _(lot 2)_ un gage en attente.

Cadrage § 6.4.

### 6.6 Recette technique du lot 1

Complète les critères de succès du cadrage § 14, qui restent la référence. Les cases marquées _(test)_ sont couvertes par un test automatique (§ 6.4).

- [x] _(test)_ Deux sessions du même compte ne produisent ni double pénalité ni double attribution. _(`RattrapageServiceTest::testDeuxRattrapagesConcurrentsNeRetirentQuUnPv`, `MissionServiceTest::testUneDoubleValidationNEnregistreQuUneValidation`)_
- [x] _(test)_ Une réponse envoyée après la bascule est refusée avec un message en texte. _(`JourneeServiceTest::testUneReponseApresMidiEstRefuseeSansEcriture`, `TirageServiceTest::testUnChoixApresMidiEstRefuseSansEcriture` ; le message est écrit par `AccueilControleur` et `TirageControleur`, sans test)_
- [x] _(test)_ Un chargement de page après minuit applique l'expiration et produit l'événement D1. _(`RattrapageServiceTest::testUneMissionNonValideeAMinuitExpireEtCouteUnPv`)_
- [x] _(test)_ Un chargement de page après 12 h annule la mission non révélée quand l'autre joueur n'a pas choisi, sans perte de PV ni événement. _(`RattrapageServiceTest::testUnSeulChoixAMidiAnnuleLaMissionSansPerteDePv`)_
- [ ] La démonstration avec décalage d'horloge (§ 3.8) montre la bascule de 12 h et l'expiration de minuit sur deux téléphones. _(non faite sur téléphone : vue seulement dans deux contextes de navigateur à 375 px, expiration de minuit et D1 compris ; à rejouer sur deux téléphones avant la soutenance)_
- [x] La dissolution supprime les données de jeu et affiche D3 au partenaire. _(`AppairageServiceTest::testDissoudreRemetLesDeuxJoueursAZeroEtPrevientLePartenaire`, suppression en cascade du schéma ; D3 vu dans le navigateur)_
- [ ] Le parcours complet se fait au clavier, avec focus visible. _(non vérifié à la clôture du lot 1 : à faire avec les feuilles de style, encore en cours, et l'audit d'accessibilité d'avant le gel, cadrage § 12)_
- [x] L'application reste utilisable avec JavaScript désactivé. _(parcours 1 et 2 complets vus à la clôture du lot 1, voir la note de la spec #122)_
- [ ] Avant le gel (mi-mars 2027) : audit d'accessibilité, captures sur appareil réel, vidéo du parcours, export du code et sauvegarde de la base. _(cadrage § 12)_

### 6.7 Poste de développement

| Outil | Rôle | Installation |
|---|---|---|
| WAMP, PHP 8.2, MySQL | Faire tourner l'application et `sql/reinitialiser.php` | `bash scripts/installer-wamp.sh` dans Git Bash (§ 6.3) |
| GitHub CLI (`gh`) | Tickets et PR depuis le terminal | `winget install --id GitHub.cli`, puis `gh auth login` |
| Garde-fous | Refus des commits attribués à un outil d'IA | `git config core.hooksPath .githooks`, une fois par clone |

Vérifications mécaniques du code, aussi lancées par la CI à chaque PR : `bash scripts/verifier.sh`. Après une installation, relancer VS Code pour qu'il voie le nouveau PATH.

Outillage d'aide au développement :

| Outil | Rôle | Installation |
|---|---|---|
| Ponytail (plugin) | Pousse vers le changement le plus petit, sans toucher aux couches MVC ; audit (`/ponytail-audit`) et registre des raccourcis (`/ponytail-debt TODO(simplif)`) | proposé à l'ouverture du projet (`.claude/settings.json`) |
| claude-code-setup (plugin) | Recommandations de configuration de Claude Code, appliquées seulement après accord | idem |
| Graphify (CLI Python) | Graphe local du code (analyse syntaxique, aucun envoi à un LLM ni au cloud) | `winget install --id=astral-sh.uv -e`, puis `uv tool install graphifyy` |

Graphe : `graphify extract . --code-only` (résultat dans `graphify-out/`, non versionné).

---

## 7. Idées pour la suite

Pistes non engageantes, à documenter en recul réflexif plutôt qu'à développer.

- **Notification par courriel** _(lot 4)_ — l'événement déclencheur est déjà synchrone : quand un joueur choisit, une requête PHP est en cours. L'obstacle n'est pas l'ordonnancement mais l'adresse : en envoyer une supposerait de la collecter, ce que la minimisation des données exclut (cadrage § 10). Arbitrage A3 : cadrage § 6.5.
- **Notification web push** _(lot 4)_ — suppose un service worker, un abonnement VAPID et un serveur d'envoi. Hors de portée du semestre ; à décrire pour montrer que la limite est comprise.
- **Tâche planifiée** — si un cron devenait disponible, le rattrapage deviendrait un script exécuté à 12 h et à minuit, sans changer la logique : `RattrapageService` est déjà isolé pour ça.
- **Récupération de compte** _(lot 4)_ — par adresse électronique, ou par validation du partenaire. La seconde piste est plus cohérente avec la minimisation des données.
- **Défis personnalisés** _(lot 4)_ — écrits par les joueurs ou générés. Question ouverte du cadrage : qui les écrit, et qui en répond.
- **Historique et statistiques** — les tables portent déjà les horodatages nécessaires ; aucune migration ne sera requise pour les ajouter.
