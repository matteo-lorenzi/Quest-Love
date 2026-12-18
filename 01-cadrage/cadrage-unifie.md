# Quest & Love — Document de cadrage unifié

> Source unique de vérité du projet. Tient lieu de cahier des charges : il est daté, versionné et figurera en annexe du dossier.
> Toute modification de règle est reportée ici **avant** d'être codée. Toute évolution après la validation du schéma (§ 12) part en lot 4.
>
> **Version 2.22 — 18 décembre 2026.** Ajoute le lot Retouches, intercalé entre la refonte graphique et le lot 2 (§ 11) ; repousse le rendu à fin mars 2027 et réécrit la suite du rétroplanning par mois, le lot 2 passant de février à mi-mars (§ 12) ; la documentation et le pilotage forment une piste hors lot ; retours de l'encadrant du 17/12, remarques 17/12-2 et 17/12-3 (§ 16).
>
> La V2.21 (17 décembre 2026) : nuance la règle du temps serveur : aucune date ne provient d'un formulaire de jeu, et l'heure de démonstration se règle par l'écran G2 seulement si la configuration l'active, par trois moments qui ne font qu'avancer l'heure (§ 6.3) ; retours de l'encadrant du 17/12 (§ 16, [ADR-0005](../docs/adr/0005-horloge-de-demonstration.md)).
>
> La V2.20 (7 décembre 2026) : Retire la flèche retour d'A2 et A3 : on passe de l'un à l'autre par leur lien alternatif, et le retour vers A1 se fait par le navigateur ; consigne aussi les règles des champs d'A2 raccourcies, le détail n'étant nommé que par les erreurs (§ 6.6 inchangé) ; décisions du 07/12, qui remplacent le retour vers A1 du 16/09 (§ 16).
>
> La V2.19 (1er décembre 2026) : intercale la refonte graphique entre le lot 1 et le lot 2, en deux phases, Figma puis CSS ; elle reprend la finition graphique du lot 3, où restent les avatars graphiques (§ 11) ; la phase CSS se termine avant le gel du code du dimanche 13 décembre, le lot 2 ne passe qu'ensuite (§ 12) ; consigne la décision du 01/12 (§ 16, [`remarques-jury.md`](remarques-jury.md)).
>
> La V2.18 (18 novembre 2026) : retire le défi aléatoire : si les deux joueurs ont dit oui mais que l'un n'a pas choisi avant 12 h, la journée est blanche pour les deux, sans mission ni perte de PV (§ 4.2) ; la révélation n'a lieu qu'aux deux choix (§ 4.2) ; la mission non révélée à 12 h passe au statut `annule`, son défi pouvant être reproposé dès le lendemain (§ 4.6), et la colonne `origine` disparaît de `mission` (§ 7) ; l'écran D2 est retiré (§ 6.5, § 8.3, § 8.5) ; le risque du joueur qui évite la pénalité doublée couvre le choix non fait (§ 4.2, § 13) ; consigne les décisions du 18/11 (§ 16).
>
> La V2.17 (14 novembre 2026) : précise le § 7 : le défi d'une `mission` est l'une des trois propositions de son tirage, d'où une clé étrangère composite `mission(tirage_id, defi_id)` vers `tirage_proposition(tirage_id, defi_id)` (modèle de données v1.7).
>
> La V2.16 (12 novembre 2026) : normalise le tirage avant la validation du schéma (§ 7) : `tirage.date_choix` et `tirage_proposition.choisi` disparaissent, la `mission` pointant son tirage porte seule le défi retenu et l'instant du choix ; `tirage` reçoit le `duo_id` de la suppression en cascade.
>
> La V2.15 (6 novembre 2026) : reporte les décisions sur l'écran B2 avant son codage : l'onboarding des règles est obligatoire pour les deux joueurs avant l'accueil (§ 8.5), deux colonnes portent son état, `onboarding_vu` sur `joueur` et `date_activation` sur `duo` (§ 7), et « duo formé après 12 h » se calcule sur l'instant où les deux l'ont terminé (§ 4.2) ; consigne les décisions du 06/11 sur B2 (§ 16).
>
> La V2.14 (6 novembre 2026) : fixe où vit le code d'invitation avant le codage de B1 (§ 7) : colonnes de `joueur`, la ligne `duo` n'étant créée qu'à la formation, pour que `joueur.duo_id` nul reste la seule définition de « sans duo » ; supprime le rejeu automatique du code reçu par lien : il est prérempli en B1 et le joueur le valide d'un clic, pour qu'un lien ne puisse pas former un duo à son insu (§ 6.6, § 8.5) ; précise les essais qui comptent dans la limite de 5 pour un code, comptés avant d'être vérifiés pour résister aux requêtes simultanées (§ 6.6) et la variante « déjà en duo » de la salle d'attente, réservée au lien d'invitation (§ 8.5) ; consigne les décisions du 06/11 sur l'appairage (§ 16).
>
> La V2.13 (6 novembre 2026) précisait les règles des comptes avant le codage d'A2 (§ 6.6) : Argon2id imposé sans repli, donc sans limite de 72 octets ; définitions de « caractère » (point de code après NFC), de caractère spécial, de caractère de contrôle et d'espace ; NFC étendue à l'identifiant et au pseudo ; liste des mots de passe courants et comparaison de l'identifiant et du pseudo sans tenir compte des majuscules ni des accents ; consigne les décisions du 06/11 (§ 16).
>
> La V2.12 (16 octobre 2026) précisait la place de l'espace dans le mot de passe : acceptée à l'intérieur, comptée comme caractère spécial, refusée en début et en fin (§ 6.6) ; consignait les décisions du 16/10 (§ 16).
>
> La V2.11 (15 octobre 2026) séparait l'identifiant de connexion, unique, du pseudo affiché, libre (§ 6.6, § 7, § 10) ; unicité de l'identifiant insensible aussi aux accents (§ 6.6) ; consigne les décisions du 15/10 (§ 16).
> La V2.10 (14 octobre 2026) fixait les règles de sécurité des comptes avant le premier écran codé (§ 6.6 : délai après 5 échecs, mot de passe, pseudo) ; aligne le modèle de données sur le glossaire (§ 7 : `joueur`, `duo`) ; rétroplanning indicatif et checkpoints réguliers avec l'encadrant (§ 12) ; schéma présenté à un checkpoint plutôt qu'avant tout code (§ 3) ; clôt l'arbitrage A3 et requalifie le courriel en piste du lot 4 (§ 6.5, § 11) ; consigne les décisions du 14/10 (§ 16). Suivi des remarques de l'encadrant : [`remarques-jury.md`](remarques-jury.md).
> La V2.9 (18 septembre 2026) intégrait la reprise du zonage Figma suite au retour du professeur sur la lisibilité des maquettes (annotations, regroupement, variantes). La V2.8 intégrait les décisions de la séance de conception (étape 1, inventaire, parcours, zonage) ; la V2.0 fusionnait le document de référence V1 et le complément V1.1.

---

## ⚠️ Arbitrages

| # | Sujet | Statut | Détail |
|---|---|---|---|
| A1 | Révélation simultanée | Tranché le 15/09 | § 4.2 |
| A2 | Heure limite de choix (12 h) | Tranché le 15/09 | § 4.2 |
| A3 | Notification à l'attribution | Tranché le 14/10 : aucune notification au lot 1, révélation à l'accueil (C1 état 5) | § 6.5 |
| A4 | Adresse à l'utilisateur | Tranché le 15/09 : tutoiement | § 8.1 |

---

## Sommaire

1. Identité et positionnement
2. Gouvernance et organisation
3. Contraintes structurantes
4. Règles du jeu
5. Cibles et contexte d'usage
6. Points techniques
7. Modèle de données
8. Ligne éditoriale
9. Accessibilité
10. Données personnelles et cadre légal
11. Périmètre par lots
12. Rétroplanning
13. Risques
14. Critères de succès
15. Après-projet et portfolio
16. Décisions ouvertes
17. Note de fusion

---

## 1. Identité et positionnement

**Intitulé** : Quest & Love. Nom figé. Le mélange anglais-français est assumé et justifié dans le dossier par l'usage courant du lexique du jeu vidéo en anglais dans un contexte francophone.

**Pitch** : application web qui transforme le quotidien d'un couple en jeu. Chaque jour, chacun choisit un défi parmi trois propositions tirées au sort et l'attribue à l'autre. Le défi doit être réalisé dans la journée, sous peine de perdre un point de vie. À court de points, le joueur écope d'un gage rédigé par son partenaire.

**Cadre** : projet universitaire noté, M2 web éditorial, semestre 1.

**Positionnement éditorial** : ton drôle et original. Les défis de la V1 ne comportent aucun contenu intime. Choix assumé, à justifier dans le dossier : il rend l'application démontrable devant un jury et testable par des tiers.

**Ressort d'usage** : l'envie, pas le besoin. L'application ne résout pas un problème, elle ajoute quelque chose. À écrire tel quel dans le dossier pour ne pas surpromettre.

### Ce que l'application n'est pas

À reprendre dans le dossier et en ouverture de soutenance. C'est aussi un outil de décision : toute demande de fonctionnalité qui entre dans l'une de ces cases est refusée sans discussion.

- **Pas une messagerie** : aucune conversation, aucune négociation dans l'outil.
- **Pas une application de développement personnel** : ni objectifs, ni progression, ni bien-être.
- **Pas un tracker d'habitudes** : le défi est ponctuel, non répété, non mesuré dans la durée.
- **Pas une application intime** : registre exclu de la V1.
- **Pas un réseau social** : aucun partage, aucun contenu public, un duo fermé.

---

## 2. Gouvernance et organisation

### Commanditaire et validation

**Commanditaire fictif.** Projet porté en interne par le binôme, évalué par un jury d'enseignants.

**Pas de cahier des charges externe.** C'est le point le plus fragile : rien ne protège d'une dérive de périmètre, rien ne permet au jury de vérifier que le livré correspond à l'annoncé. Ce document tient donc lieu de cahier des charges. Tout écart avec le livré est justifié dans le recul réflexif : un écart assumé vaut mieux qu'un écart silencieux.

**Une seule validation formelle : la soutenance.** Deux contre-mesures :

1. **Journal de bord daté.** À chaque jalon, trois lignes : ce qui est livré, ce qui ne l'est pas, ce qui est décalé. Matière directe pour la section « conduite de projet » du dossier.
2. **Validations orales opportunistes.** Faire valider le périmètre en S4 et le schéma BDD en S8 par un enseignant, même officieusement. Cinq minutes qui suppriment le principal risque du projet.

### Équipe et répartition

Deux personnes aux compétences équivalentes. Répartition **par écran** plutôt que par couche technique, pour éviter deux personnes dans les mêmes fichiers.

| Personne | Périmètre |
|---|---|
| A | Authentification, appairage, profil, écran de statut du couple |
| B | Tirage, écran du défi du jour, validation, historique |
| Commun | Modèle de données, charte graphique, guide de style, dossier, soutenance |

**Accueil face-à-face (15/09)** : A porte le composant face-à-face (colonnes des deux joueurs), B la zone d'action située dessous.

Un point de synchronisation hebdomadaire fixe, branches Git séparées, fusion en fin de semaine.

### Règle d'arbitrage en binôme

Pas de chef de projet, mais un mécanisme de départage :

1. ce document fait foi ;
2. s'il est muet, **l'option au périmètre le plus réduit l'emporte** ;
3. si le désaccord persiste, il est posé à l'enseignant au cours suivant.

Règle auto-appliquante, qui pousse structurellement vers la livraison.

---

## 3. Contraintes structurantes

| Contrainte | Conséquence |
|---|---|
| Hébergement Azrael, HTTPS obligatoire | Application réellement en ligne, sessions PHP, RGPD applicable |
| PHP 8.2 | Rendu côté serveur, `password_hash()`, PDO en requêtes préparées |
| MariaDB 10 | Schéma présenté et validé avec l'enseignant lors d'un checkpoint (§ 12) ; d'ici là, tables provisoires reconstruites depuis `sql/` (description technique § 6.3) |
| Aucune tâche planifiée (cron) | Expiration et révélation calculées paresseusement au chargement de page |
| Livraison par lots validés | Le lot 1 doit être complet de bout en bout |
| `debug.php` à installer dans le dossier | Dès S2 |
| Soutenance de 15 minutes | Démo de 5 minutes maximum, répétée, sur deux téléphones réels |

---

## 4. Règles du jeu

### 4.1 Cycle quotidien (figé)

1. Chaque joueur reçoit chaque jour **3 défis tirés au hasard** dans la bibliothèque (règles de tirage : § 4.6).
2. Il en choisit **un seul**, attribué à son partenaire.
3. Rôles symétriques : **1 défi actif par joueur et par jour**, dans les deux sens.
4. Le défi expire **à minuit, heure serveur** (`Europe/Paris`), le jour de son attribution.

### 4.2 Modèle temporel (tranché le 15/09)

**Participation**
- À la première connexion du jour, **entre 00 h et 12 h**, chaque joueur répond à « On joue aujourd'hui ? ». Réponse définitive.
- La journée est jouée **uniquement si les deux répondent oui**.
- Un « non », ou une absence de réponse à 12 h, rend la journée **blanche** : aucun défi, aucune perte de PV.
- Si le partenaire a déjà répondu non, la question n'est pas posée.

**Choix** : après deux oui, chaque joueur choisit entre 00 h et 12 h. Choix **définitif**, accepté uniquement si l'horodatage serveur est antérieur à 12 h.

**Révélation** : le défi est visible par son destinataire dès que les deux joueurs ont choisi. Sans les deux choix à 12 h, aucune révélation : la journée est blanche (ci-dessous). Remplace le 18/11 « au premier des deux événements : les deux ont choisi, ou il est 12 h ».

**Choix manquant à 12 h** (tranché le 18/11)
- Si les deux joueurs ont dit oui mais que l'un au moins n'a pas choisi à 12 h, la journée est **blanche pour les deux** : aucune mission, aucune perte de PV, y compris pour le joueur qui a choisi.
- La mission qu'il avait attribuée, jamais révélée, est **annulée** à 12 h (§ 7) ; son défi n'est pas compté comme reçu (§ 4.6).

**Défi aléatoire** (15/09, remplacé le 18/11 par la règle ci-dessus) : à 12 h, le partenaire d'un joueur passif recevait un défi tiré parmi les 3 propositions de ce dernier, privé de son choix ; si aucun n'avait choisi, chacun recevait un défi tiré parmi les propositions de l'autre, signalé « choisi par le hasard ».

| Réponses | Choix à 12 h | Résultat |
|---|---|---|
| Oui / Oui | Les deux | Journée normale |
| Oui / Oui | Un seul ou aucun | Journée blanche |
| Oui / Non | — | Journée blanche |
| Absence de réponse | — | Journée blanche |

**Duo formé après 12 h** : premier jour de jeu le lendemain. L'instant de référence est `duo.date_activation`, posée quand les deux joueurs ont terminé ou passé l'onboarding (§ 8.5), et non la saisie du code : un duo activé après 12 h joue le lendemain, et l'accueil affiche « premier jour de jeu demain ».

**Risque accepté** : un joueur en dette de gage peut répondre non, ou dire oui sans choisir, chaque jour pour éviter la pénalité doublée ; ne pas choisir prive aussi son partenaire de sa journée. À analyser en recul réflexif.

**Choix assumé : bascule à 12 h.** La persona principale ouvre l'application en tout début ou toute fin de journée. Un couple qui ne se connecte que le soir ne peut pas jouer : la journée est blanche. Ce choix est délibéré : il garantit une demi-journée pour réaliser le défi et une révélation commune, sans tâche planifiée. Il est justifié dans le dossier, observé avec le couple témoin et analysé en recul réflexif.

### 4.3 Validation

- Le destinataire déclare le défi **réalisé**, après confirmation. Déclaration **définitive**.
- L'émetteur dispose d'une **fenêtre de contestation de 24 h** (lot 2). Principe de confiance : la contestation est un lien discret, jamais mise en avant, **visible du seul émetteur**. L'écran du défi reçu (C3) n'affiche aucune mention de contestabilité, ni pendant le défi ni après sa réalisation.
- Passé ce délai, le défi est définitivement acquis.
- Preuve photo ou vidéo hors périmètre.

### 4.4 Points de vie

| Événement | Effet | Lot |
|---|---|---|
| Départ | 5 PV | 1 |
| Défi non réalisé avant minuit | −1 PV | 1 |
| Défi non réalisé, gage en attente | −2 PV | 2 |
| Défi contesté par l'émetteur | −1 PV (−2 si gage en attente) | 2 |
| Journée blanche | Aucun effet | 1 |
| 0 PV atteint | Lot 1 : retour à 5 PV avec écran d'événement (D5) ; lot 2 : déclenchement du gage | 1 / 2 |

### 4.5 Gages (lot 2)

- À 0 PV, le partenaire est invité à rédiger un gage libre : proposition prioritaire à la connexion, non bloquante.
- Les PV repassent **immédiatement à 5**.
- Le gage est **en attente dès sa rédaction**. Tant qu'au moins un gage est en attente, la pénalité passe à **2 PV, plafonnée à 2**.
- Le joueur concerné marque le gage réalisé. **Une seule contestation par gage** : le gage contesté repasse en attente, **sans perte de PV** ; la déclaration suivante est définitive.
- Pas d'échéance sur un gage (risque accepté, recul réflexif).
- Liste vide : la pénalité revient à 1 PV.

### 4.6 Bibliothèque et tirage

- Environ **50 défis** pour la V1, répartis en 4 à 5 catégories.
- Les 3 propositions sont tirées parmi les défis **jamais reçus par le destinataire**, sans doublon entre elles.
- Seul le défi **révélé** est exclu (une mission annulée ne compte pas), **par destinataire** : 50 jours de jeu avant répétition.
- Une proposition non choisie n'est **pas reproposée pendant 3 jours**.
- Le défi d'une mission annulée (§ 4.2) peut être reproposé **dès le lendemain** : il n'est ni exclu ni soumis aux 3 jours (tranché le 18/11).
- Quand le réservoir d'un destinataire compte moins de 3 défis, son cycle repart à zéro.
- Registre : drôle, original, ancré dans le quotidien du couple, réalisable en une journée, sans dépense ni contenu intime.
- Méthode et contraintes de rédaction : § 8.4.

## 5. Cibles et contexte d'usage

### Cible prioritaire

Jeunes couples de 20 à 35 ans environ, à l'aise avec le mobile, en recherche de complicité ludique.

### Contexte d'usage : mobile d'abord

- Maquettes produites en priorité au format mobile ; le desktop est une adaptation.
- Cibles tactiles d'au moins 44 × 44 px.
- Une action principale unique par écran.
- La démo se fait sur deux téléphones : l'affichage mobile est un livrable évalué, pas un confort.

### Couple témoin

Aucun testeur identifié à ce jour. Recruter **un couple extérieur au binôme**, qui utilise l'application **trois jours consécutifs** avant le gel du code de mi-mars 2027 (§ 12). Trois jours suffisent pour observer un cycle complet, une expiration et un gage. Les retours alimentent la section « tests utilisateurs » du dossier, rare dans les projets étudiants et systématiquement valorisée.

---

## 6. Points techniques

### 6.1 Calculs paresseux

À chaque chargement de page, un script, dans une transaction avec verrou : repère les missions échues au statut `en_cours` et applique les pénalités ; évalue la participation et la révélation ; à partir de 12 h, annule les missions non révélées (journée blanche, § 4.2). Puis il rend la page. Solution retenue faute de cron, à justifier dans le dossier technique.

### 6.2 Tirage persistant

Les 3 propositions du jour sont enregistrées en base dès leur première génération, puis relues. Sinon, un rechargement permettrait de retirer jusqu'à obtenir un défi facile.

### 6.3 Temps serveur uniquement

- Échéances calculées en PHP, fuseau fixé explicitement : `date_default_timezone_set('Europe/Paris')`. Aucune date ne provient d'un formulaire de jeu.
- Heure de démonstration : réglable depuis l'écran G2 seulement si la configuration du serveur active la démonstration, par trois moments fixes qui ne font qu'avancer l'heure, jamais par une heure saisie ([ADR-0005](../docs/adr/0005-horloge-de-demonstration.md)).
- Bornes de journée calculées par le calendrier (`today`, `tomorrow`), **jamais par addition de 86 400 secondes** : les jours de changement d'heure durent 23 h ou 25 h.
- Une journée de jeu est identifiée par une date `AAAA-MM-JJ`. Fenêtre de contestation calculée avec `modify('+24 hours')`. Validité du code d'invitation calculée avec `modify('+60 minutes')`.
- Secondes intercalaires sans effet (insérées à 1 h ou 2 h, heure de Paris, non représentées par PHP ni MariaDB).

### 6.4 Jeu de données

- **Jeu de données de démonstration reproductible**, rechargeable en une commande : un duo, quelques jours d'historique, une journée blanche par refus et une par choix manquant, un gage en attente (lot 2).

### 6.5 Notifications — [A3]

Une vraie notification push suppose service worker, abonnement VAPID et infrastructure d'envoi : hors de portée du lot 1, probablement du semestre.

Nuance à écrire dans le dossier technique : **l'événement déclencheur est synchrone**. Quand un joueur choisit, une requête PHP est déjà en cours ; l'obstacle n'est pas l'ordonnancement mais l'infrastructure d'envoi. Cela montre que la limite a été comprise, pas subie.

| Niveau | Mécanisme | Lot |
|---|---|---|
| Retenu | Révélation à la connexion, avec indicateur visuel non ambigu dès l'accueil | 1 |
| Documenté | Courriel déclenché au choix | 4 |
| Documenté | Web push via PWA et service worker | 4 |

**Tranché le 14/10** :

- **Aucune notification au lot 1.** Le joueur découvre sa mission en ouvrant l'application. Prix accepté : un joueur qui ne revient que le soir dispose de moins de temps pour la réaliser ; risque déjà documenté, observé avec le couple témoin.
- **L'indicateur non ambigu est l'état 5 de C1 (révélation)**. Il est porté par du texte et une forme, jamais par la couleur seule (§ 9). Rien d'autre : ni pastille sur la navigation, ni compteur dans le titre de l'onglet. L'événement D2 « le hasard a choisi », qui le précédait, est retiré le 18/11 avec le défi aléatoire (§ 4.2).
- **Le courriel passe en lot 4.** L'envoyer supposerait de collecter une adresse électronique, ce que le § 10 exclut au nom de la minimisation des données. Il reste une piste documentée, avec cette contradiction écrite.

### 6.6 Sécurité

`password_hash()`, PDO en requêtes préparées, HTTPS, régénération de session à la connexion, protection CSRF sur les formulaires d'écriture, échappement systématique des textes libres. **Limite de 5 tentatives** puis délai sur la connexion et la saisie du code d'invitation.

Règles des comptes, tranchées le 14/10 avant le premier écran codé. Référence : recommandation de la CNIL sur les mots de passe (délibération de 2022), au niveau le plus exigeant (« mot de passe seul »), bien que la limitation des tentatives autoriserait un niveau inférieur.

**Limitation des tentatives**

- 5 échecs en 15 minutes déclenchent une attente de 15 minutes avant tout nouvel essai.
- Comptage par identifiant **et** par session : changer d'identifiant ou de session ne remet pas le compteur à zéro.
- S'applique à la connexion (A3) et à toute vérification d'un code d'invitation (saisie en B1, y compris celle d'un code reçu par lien, prérempli après inscription ou connexion).
- Les inscriptions (A2) sont aussi freinées par adresse IP seulement : 30 envois en 15 minutes, puis attente de 15 minutes, sous un type de tentative propre. Chaque envoi compte, réussi ou non. À la connexion, un identifiant inconnu est vérifié contre une empreinte leurre, pour que le temps de réponse ne révèle pas l'existence d'un compte.
- Un essai est compté avant d'être vérifié, et libéré s'il réussit : seuls comptent les essais enregistrés plus tôt, donc des requêtes simultanées ne dépassent pas la limite.
- Pour un code, comptent comme échec : le propre code du joueur, un code expiré, un code « pas valable » (faux, régénéré, ou dont le propriétaire est déjà en duo : ces trois cas ne sont pas distingués). Ne comptent pas : un essai refusé pendant l'attente, un texte qui n'a pas la forme d'un code (8 caractères de l'alphabet, UTF-8 valide), la requête d'un joueur déjà en duo. Les compteurs sont ceux du joueur et de la session.
- L'attente est annoncée en texte, avec l'heure à laquelle réessayer ; jamais de blocage définitif du compte.

**Définitions communes** (identifiant, pseudo, mot de passe), tranchées le 06/11

- Les trois textes sont normalisés en NFC avant tout contrôle, et le mot de passe l'est aussi avant `password_hash` et `password_verify`. Un texte qui n'est pas de l'UTF-8 valide est refusé.
- Un **caractère** est un point de code Unicode, compté après la NFC : c'est l'unité de longueur des colonnes `VARCHAR`. Un « é » vaut un caractère, composé ou décomposé.
- Les caractères de contrôle (catégorie Unicode `Cc` : tabulation, saut de ligne…) sont refusés dans les trois champs.
- Une **espace** est tout séparateur Unicode (catégorie `Z` : espace ordinaire, insécable…).
- Pour l'identifiant et le pseudo, les espaces des bords sont retirées avant les contrôles ; le mot de passe n'est jamais rogné, il est refusé (voir ci-dessous).

**Mot de passe**

- 12 à 64 caractères ; espaces et accents acceptés.
- L'espace compte comme caractère spécial (liste de l'OWASP), ce qui permet les phrases de passe et porte l'ensemble des caractères spéciaux au-delà des 37 demandés par la CNIL (ponctuation du clavier, espace, `€ £ § ° µ ²`…). Elle est refusée en début et en fin de mot de passe, où elle serait invisible dans un champ masqué.
- Au moins une majuscule, une minuscule, un chiffre et un caractère spécial. Est **spécial** tout caractère qui n'est ni une lettre, ni un chiffre, ni une marque combinante, ni un caractère de contrôle ou invisible : ponctuation, symboles, émojis et espace.
- Refusé s'il figure dans la liste des mots de passe les plus courants, ou s'il contient l'identifiant ou le pseudo. Liste : « 100k most used passwords » du NCSC (via SecLists), entrées de 12 caractères ou plus ; la comparaison ignore les majuscules et les accents, et le joueur est informé que ces mots de passe sont refusés (CNIL 2022-100). Pour l'identifiant et le pseudo, la comparaison ignore elle aussi les majuscules et les accents, et une valeur de moins de 3 caractères (un pseudo court) n'est pas comparée, faute de quoi elle bloquerait presque tout mot de passe.
- Jamais de renouvellement imposé ; copier-coller autorisé (gestionnaires de mots de passe).
- Chaque critère manquant est nommé en texte, à côté du champ (§ 9).
- Stockage par `password_hash` en Argon2id, imposé et sans repli (disponible sur Azrael et sur WAMP, vérifié le 16/10, #10), avec les paramètres par défaut de PHP. Argon2id ne tronque pas le mot de passe : aucune limite de 72 octets à contrôler. Les empreintes d'un autre algorithme restent vérifiables par `password_verify`.

**Identifiant** (sert à se connecter, jamais affiché au partenaire)

- 3 à 30 caractères : lettres (accents acceptés), chiffres, tiret, tiret bas et point ; pas d'espace.
- Unique sans tenir compte des majuscules ni des accents : « Matteo » et « matteo », ou « Léa » et « Lea », ne peuvent pas coexister.

**Pseudo** (prénom ou surnom affiché au partenaire)

- 1 à 30 caractères imprimables (hors caractères de contrôle), espaces, accents et émojis acceptés ; un pseudo vide après retrait des espaces des bords est refusé.
- Aucune unicité : plusieurs joueurs, même au sein d'un duo, peuvent porter le même pseudo.
- Échappé à l'affichage comme tout texte libre.

Ces règles rendent plus probable l'oubli du mot de passe, qui fait perdre le compte (§ 10) : l'avertissement à l'inscription et l'autorisation du copier-coller en sont la contrepartie.

### 6.7 Sessions multiples et idempotence

Un même compte ouvert sur deux appareils est le scénario normal de la soutenance. Les sessions PHP restent indépendantes et toute écriture doit être idempotente côté base. La contrainte d'unicité sur le tirage quotidien couvre le cas principal ; vérifier aussi la double validation d'une même mission.

### 6.8 Navigateurs cibles

- Safari iOS, deux dernières versions majeures.
- Chrome Android, deux dernières versions majeures.
- Firefox et Chrome sur poste fixe, dernière version (pour le jury).

---

## 7. Modèle de données

Préliminaire, à affiner puis faire valider en S8. Détail : [`modele-donnees.md`](../04-technique/modele-donnees.md). Noms alignés sur le glossaire (`GLOSSARY.md`) le 14/10 : `joueur` et `duo`, jamais « utilisateur » ni « couple » dans le code.

| Table | Champs principaux | Contraintes |
|---|---|---|
| `joueur` | id, identifiant, pseudo, mdp_hash, code_invitation (nullable), date_expiration_code (nullable), duo_id (nullable), onboarding_vu, pv, date_creation | Pas d'adresse électronique ; identifiant unique sans tenir compte des majuscules ni des accents, pseudo libre (§ 6.6) ; compte réappairable après dissolution ; code unique, à usage unique, valable 60 minutes, régénérable ; `duo_id` nul = sans duo ; `onboarding_vu` booléen, défaut 0, remis à 0 pour les deux joueurs à chaque formation de duo |
| `duo` | id, date_creation, date_activation (nullable) | Créé quand le deuxième joueur saisit le code, jamais avant : un duo porte exactement deux joueurs ; suppression en cascade ; `date_activation` nulle à la formation, posée quand les deux joueurs ont terminé l'onboarding |
| `participation` | id, duo_id, joueur_id, date_jour, reponse, date_reponse | Unicité (`joueur_id`, `date_jour`) |
| `categorie` | id, libelle | — |
| `defi` | id, titre, description, categorie_id | — |
| `tirage` | id, duo_id, date_jour, emetteur_id, destinataire_id | Unicité (`emetteur_id`, `date_jour`) |
| `tirage_proposition` | id, tirage_id, defi_id | Unicité (`tirage_id`, `defi_id`) ; le choix n'est pas stocké ici : la `mission` pointe son tirage |
| `mission` | id, duo_id, tirage_id, defi_id, emetteur_id, destinataire_id, date_attribution, date_revelation, date_decouverte, date_limite, statut, date_validation | Unicité (`tirage_id`) : un seul choix par tirage ; clé étrangère composite (`tirage_id`, `defi_id`) vers `tirage_proposition` : le défi retenu est l'une des trois propositions du tirage |
| `gage` | id, duo_id, auteur_id, destinataire_id, texte, date_creation, statut, nb_contestations | Une contestation maximum |
| `tentative` | id, cle (identifiant, joueur, session ou IP), type (`connexion` / `code` / `inscription`), date | Limitation des essais |

### Statuts de `mission`

```
attribue_non_revele → en_cours → valide → acquis
         │               │          │
         ▼               ▼          ▼
      annule          expire     conteste
```

- `attribue_non_revele → annule` : à 12 h, quand l'autre joueur n'a pas choisi (journée blanche, § 4.2). État terminal, sans effet sur les PV ; le défi n'est pas compté comme reçu (§ 4.6).
- `valide → acquis` : après la fenêtre de contestation de 24 h.
- `date_decouverte` distingue « défi découvert » et « défi jamais découvert » à l'expiration.

**Point de vigilance.** Les contraintes d'unicité sur `tirage` et `participation` sont la seule protection contre un double envoi depuis deux appareils ou un double clic. Elles sont posées **en base**, pas seulement vérifiées en PHP.

## 8. Ligne éditoriale

### 8.1 Adresse à l'utilisateur (tranché le 15/09)

**Tutoiement intégral** dans toute l'application, défis compris. Pages légales en **tournures impersonnelles**. Règle écrite en tête du guide de style.

### 8.2 Voix de l'application (tranché le 15/09)

Posture de **maître du jeu** : annonce, dramatise légèrement. **Pas de « je »**. **Ne juge jamais le joueur** : l'humour vise la situation, pas la personne.

Exemple de référence : « Minuit a sonné. Le défi s'est envolé, et un cœur avec lui. »

### 8.3 Guide de style et textes d'interface

Les textes d'interface sont des fonctionnalités du projet : rédigés, versionnés et relus comme du contenu, pas improvisés dans le code. **Rédaction définitive en S6**, pendant l'intégration HTML/CSS, en remplacement des simples textes d'attente.

Écrans concernés (inventaire complet : fichier d'inventaire des écrans) :

- accueil face-à-face selon ses états, dont défi réalisé, journée blanche (quatre variantes, dont « un des deux n'a pas choisi ») et premier jour demain ;
- « On joue aujourd'hui ? » et attente de la réponse du partenaire ;
- salle d'attente, erreurs d'appairage, onboarding des règles ;
- tirage en éventail et carte piochée ;
- confirmation de validation ;
- écrans d'événement enchaînés : expiration (dont « jamais découvert »), perte de PV, duo dissous ; contestation au lot 2 ;
- déclenchement, rédaction et liste des gages (lot 2) ;
- dissolution du duo et suppression de compte, avec avertissement d'irréversibilité ;
- avertissement mot de passe à l'inscription ;
- erreurs et états vides.

### 8.4 Rédaction des défis

**Contrainte de point de vue.** Un défi tiré est attribué à l'autre : chaque défi est écrit **du point de vue de celui qui le reçoit**, jamais de celui qui le choisit. À poser avant d'écrire, sinon la moitié de la bibliothèque est à reprendre.

**Méthode** (catégories déduites plutôt que décidées a priori) :

1. **S3** — écrire 5 défis prototypes pour valider point de vue, longueur utile et registre ;
2. **avant S5** — porter le total à 15, librement, sans catégorie ;
3. **S5** — observer les regroupements et figer 4 à 5 catégories ;
4. **vacances de la Toussaint** — écrire les 35 restants en équilibrant les effectifs.

Familles probables, à confirmer : attention, complicité, action, expression, absurde.

La bibliothèque est le contenu que le jury lira en premier.

### 8.5 Ambiance graphique et principes d'interface

Minimalisme retenu, référence Duolingo. Hypothèse à valider : **structure minimaliste, chaleur ponctuelle**. Expressivité concentrée sur quatre moments : révélation du défi, validation, perte de PV, déclenchement du gage.

**Principes d'interface retenus au zonage (15/09)**

- **Accueil en face-à-face** : deux colonnes symétriques (avatar, pseudo, jauge de PV, état du jour, gages en lot 2), élément commun au duo au centre, action principale pleine largeur en dessous. Pas de cadrage « versus » : aucun score, aucun signe de rivalité.
- **Tirage en éventail** : 3 cartes face cachée ; la carte touchée sort du lot et se révèle. Toucher une autre carte la remplace : aucune action « reposer ». « Attribuer » valide sans écran de confirmation.
- **Confirmations** en panneau bas, y compris la déclaration « défi réalisé » depuis l'accueil. **Exception** : dissolution du duo et suppression de compte ont un écran dédié (F2, F3), exigé par le § 10 ; retour et annulation ramènent à l'écran d'origine.
- **Défi reçu réalisé** : variante de l'état 6 de l'accueil (ex-état 7, sans cadre séparé depuis le 18/09) ; le bloc du défi envoyé affiche son statut (en cours, réalisé, expiré).
- **Onboarding (B2)** : après l'appairage, chacun des deux joueurs parcourt trois écrans, une règle par écran avec la progression (1 / 3) : le défi attribué au partenaire chaque jour (tirage en éventail, choix définitif) ; la bascule à 12 h et la journée blanche ; les points de vie et l'expiration à minuit. Pas de gage au lot 1. Textes selon le § 8, identiques à toute heure. Bouton « Passer » sur chaque écran ; « Passer » et le bouton du dernier écran ont le même effet : le joueur a terminé l'onboarding. Un abandon en cours reprend à la première règle (`TODO(simplif)` : pas de reprise à l'étape, à revoir si le couple témoin s'en plaint). L'onboarding est recommencé à chaque nouvel appairage. L'état est porté par `joueur.onboarding_vu` (§ 7), donc identique sur tous les appareils.
- **Accès au jeu (verrou)** : le joueur n'accède à l'accueil (C1), au tirage (C2) et au défi reçu (C3) que lorsque les deux joueurs du duo ont terminé l'onboarding ; tant que ce n'est pas le cas, il est renvoyé vers B2. Restent accessibles : quitter le duo (F2), profil (F1), règles (B3), événements, suppression de compte. Un joueur qui ouvre B2 alors que les deux ont terminé est renvoyé vers C1.
- **Variante d'attente de B2** : le joueur qui a fini avant son partenaire voit « en attente de {pseudo} » ; l'écran est vérifié à chaque chargement et mène à C1 dès que le partenaire a fini. Il propose « Règles complètes » (B3) et « Quitter mon duo » (F2), sans « Passer ». Étape absente ou invalide : première règle ; au-delà de la dernière : accueil. Un partenaire qui ne finit jamais laisse l'autre en attente : la sortie prévue est « Quitter mon duo », à observer avec le couple témoin.
- **Règles complètes (B3)** : accessibles depuis B2 (« Règles complètes »), depuis C1 dans le cas « premier jour demain » et depuis F1. Le retour ramène à l'écran d'origine, à la même étape s'il s'agit de B2.
- **« Pas aujourd'hui »** : réponse définitive, donc confirmée en panneau bas. Une réponse envoyée après 12 h (horodatage serveur) est refusée avec un message d'erreur en texte, et l'accueil est rechargé dans son état réel.
- **Connexion** : joueur en duo vers l'accueil (vers B2 si l'onboarding de son duo n'est pas terminé par les deux, voir « Accès au jeu ») ; sans duo, vers la salle d'attente, où le code conservé est prérempli. Le joueur le valide d'un clic : aucun duo ne se forme sans son geste (relecture du 06/11, qui remplace « vers B2 si un code valide a été conservé »).
- **Code d'invitation** : valable **60 minutes**, affiché en texte statique ; un joueur connecté sans duo qui ouvre un lien arrive en salle d'attente, champ prérempli ; après dissolution, le code reçu n'est pas conservé. La salle d'attente vérifie la formation du duo au chargement de la page.
- **Salle d'attente (B1)** : compte obligatoire pour jouer. Code d'invitation régénérable par un lien discret « nouveau code » (l'ancien code est invalidé). Sortie par une flèche ← en en-tête, vers le profil (F1) complet, en état « sans duo » (pas de partenaire ni de dissolution). Retour du profil vers la salle d'attente par la même flèche.
- **Joueur déjà en duo** : la connexion mène directement à l'accueil (C1), ou à B2 si l'onboarding n'est pas terminé par les deux. S'il arrive sur la salle d'attente par un lien d'invitation, il voit une variante « déjà en duo », à condition que les deux joueurs aient terminé l'onboarding (sinon il est renvoyé vers B2 d'abord) ; sans lien (rechargement de la salle d'attente après la formation du duo, URL saisie), il est renvoyé à l'accueil (C1), ou à B2 tant que l'onboarding n'est pas terminé par les deux ; après la saisie d'un code valide, il est envoyé vers B2. La variante montre : ni code ni saisie, rappel du duo actuel, consigne de quitter son duo pour en rejoindre un autre, retour à l'accueil en action principale et « quitter mon duo » (vers F2) en action secondaire.
- **Navigation** : barre basse (Accueil, Gages, Historique, Profil), masquée sur les sous-écrans focalisés, les écrans d'événement, B2 et sa variante d'attente (elle ouvrirait un chemin vers C1 sans terminer l'onboarding).
- **Avatars** : initiale ou pictogramme généré en lot 1 ; version graphique en lot 3. Aucune photo (minimisation, § 10).
- Les **points de vie** sont le principal objet graphique, sans reposer sur la couleur seule.
- Corpus de 3 à 5 références en S5, avec pour chacune ce qui est retenu précisément.

**Convention d'annotation du zonage (18/09).** Trois formes, choisies selon ce que l'annotation désigne :

- *Étiquette in situ* : sur tout élément actif important (action principale ou secondaire, champ, lien, flèche de retour, onglet de navigation), libellé et destination écrits directement sur l'élément (`Libellé → ID`), sans flèche.
- *Annotation groupée* : une unité livrant plusieurs informations (carte, formulaire, en-tête, colonne) reçoit une seule flèche vers son conteneur, texte en liste de deux à quatre lignes, terminée par des points de suspension si elle continue.
- *Note d'écran* : une variante, un popover ou un dialogue standard n'ouvre pas de cadre séparé ; elle est documentée en note sous le cadre concerné, préfixée « Variante · » ou « Erreur · », qui ne décrit que le delta. Un cadre séparé n'est créé que si le zonage change réellement.

Seuil de lisibilité : au-delà de huit annotations sur un cadre, regrouper avant d'en ajouter une de plus.

**Composants annotés une seule fois.** Le socle C1, la carte de défi, le panneau bas de confirmation et le gabarit d'écran d'événement (D1, D3, D5) sont des composants Figma isolés, annotés une seule fois. Toute modification se fait sur le composant, jamais sur une instance.


## 9. Accessibilité

**Niveau visé** : WCAG 2.1 AA sur le périmètre du lot 1, avec une déclaration honnête de ce qui est couvert ou non.

| Exigence | Mise en œuvre |
|---|---|
| Contrastes 4,5:1 (texte) et 3:1 (interface) | Vérifiés à la définition de la palette, en S5 |
| Pas d'information portée par la couleur seule | PV et statuts combinent forme, texte et couleur |
| Structure sémantique | `main`, `nav`, titres hiérarchisés, listes |
| Formulaires | `label` sur chaque champ, erreurs annoncées en texte |
| Navigation clavier | Parcours complet, focus visible conservé |
| Cibles tactiles | 44 × 44 px minimum pour toute zone interactive, sans exception : un pictogramme ou un lien plus petit reçoit une surface tactile de 44 × 44 px |
| Zoom | Utilisable à 200 % |
| Langue | `lang="fr"` |
| Animations | Respect de `prefers-reduced-motion` |
| Éventail de cartes | Cartes exposées comme boutons ordonnés, partie visible ≥ 44 px, parcours clavier, carte affichée directement sans animation en mouvement réduit |

**Compte à rebours JavaScript** : motif problématique (mise à jour automatique, pression temporelle, annonces répétées). L'échéance doit aussi être lisible en texte statique.

**Vérification avant le gel du code** (mi-mars 2027, § 12) : outil automatique, navigation clavier complète, lecteur d'écran mobile sur le chemin critique. Résultats et écarts forment une section du dossier.

---

## 10. Données personnelles et cadre légal

Application publique stockant des contenus produits par des personnes identifiables : le RGPD s'applique.

### Minimisation

Le modèle est déjà vertueux : un identifiant, un pseudo (prénom ou surnom, au choix du joueur) et une empreinte de mot de passe, ni nom, ni date de naissance, ni géolocalisation.

### Adresse électronique (tranché le 15/09)

- **Aucune adresse électronique**. Mot de passe oublié = compte perdu.
- **Avertissement en une phrase** sous le champ mot de passe, sans case à cocher.
- **Conditions d'utilisation** acceptées par une mention avec lien sous le bouton d'inscription, sans case.
- Récupération de compte (e-mail ou partenaire) documentée en lot 4.

### Contenus libres

Les gages sont rédigés librement, sans modération ni signalement. Acceptable dans un duo fermé et consenti, mais à écrire dans les conditions d'utilisation et à analyser en recul réflexif : la responsabilité éditoriale d'une plateforme sur des contenus qu'elle ne voit pas.

### Suppression (point fort à valoriser)

- **Dissolution unilatérale** du duo : suppression définitive et immédiate des missions, tirages, participations et gages, sans corbeille.
- **Comptes conservés** et réappairables ; le partenaire est informé à sa prochaine connexion, puis dirigé vers la salle d'attente.
- **Suppression de compte distincte**, qui entraîne la dissolution du duo s'il existe.
- Écran de confirmation explicite dans les deux cas, sans ressaisie du mot de passe : l'écran dédié suffit à rendre l'action consciente.

### Pages légales (livrables éditoriaux, S6)

- **Mentions légales** : éditeur, hébergeur, directeur de publication.
- **Politique de confidentialité** : données, finalité, durée, droits, contact.
- **Conditions d'utilisation** : règles du jeu, absence de modération, responsabilité des joueurs.

---

## 11. Périmètre par lots

| Lot | Contenu | Statut |
|---|---|---|
| **1 — Duo et défi du jour** | Inscription, connexion, appairage par code, participation quotidienne, tirage en éventail, choix et attribution, révélation, validation, expiration automatique, **compteur de PV et perte d'1 PV à l'expiration**, accueil face-à-face, dissolution et suppression de compte, pages légales | Obligatoire, complet |
| **Refonte graphique** | Style définitif de l'application, en deux phases : la phase Figma (trames des sections et des briques, direction graphique, pistes, design system validé), puis la phase CSS (report dans l'application). Reprend la finition graphique du lot 3 ; les initiales du lot 1 sont gardées | Intercalée entre le lot 1 et le lot 2, terminée |
| **Retouches** | Corrections et améliorations du lot 1 d'après les retours de l'encadrant et de l'usage (glossaire) : horloge de démonstration G2 (spec #165, livrée), mise en service sur Azrael et répétition sur deux téléphones (#168) | Intercalé entre la refonte graphique et le lot 2, en cours |
| **2 — Gamification** | Contestation, gages (déclenchement, rédaction, liste, contestation), pénalité doublée, historique | Planifié de février à mi-mars 2027 (§ 12) |
| **3 — Confort** | Catégories et filtres, statistiques du couple, changement de mot de passe et de pseudo, avatars graphiques | Optionnel |
| **4 — Perspectives** | Défis personnalisés (humain ou IA), preuve photo/vidéo, notification par courriel (suppose une adresse électronique, exclue par le § 10), web push, récupération de compte, punition du joueur passif (aucune au lot 1 : son choix manquant rend la journée blanche pour les deux) | Non développé, documenté en recul réflexif |

**Élargissement du lot 1 (15/09).** Le compteur de PV et la perte à l'expiration passent au lot 1 : implémentation isolée (une colonne, quelques lignes dans le calcul d'expiration déjà prévu), sans les conséquences associées. Le lot 1 gagne un enjeu démontrable. Décision révisant Q1 de l'inventaire, à consigner au journal de bord.

**Refonte graphique (01/12).** Le lot 1 est fonctionnel de bout en bout mais garde l'allure d'un fil de fer. La refonte graphique (glossaire) lui donne son style définitif avant le lot 2 : un lot 1 fini et soigné vaut mieux qu'un lot 2 entamé (§ 14, critère 4). Décision consignée dans [`remarques-jury.md`](remarques-jury.md) ; spec #132.

**Retouches (17/12).** Les retours de l'encadrant du 17/12 portent sur le lot 1 déjà livré : ils passent avant la gamification, dans un lot à part (glossaire). Retouches ne contient que des changements du produit ; la documentation et le pilotage du projet (vue d'ensemble, plan de marche, aiguillage du README) forment une piste hors lot, sans écran ni code (§ 12).

La question « qui écrit les défis personnalisés, un humain ou une IA ? » reste ouverte et nourrit la section perspectives.

Le **lot 2 est une variable d'ajustement** : le lot 1 étant terminé (27/11), il est planifié après Retouches, de février à mi-mars 2027 ; ce qui n'est pas fini à mi-mars est abandonné sans état d'âme et documenté comme tel (§ 12).

## 12. Rétroplanning

**Dates** : rendu repoussé à **fin mars 2027** (décision du 18/12), date exacte et date de soutenance à confirmer avec l'encadrant. L'hypothèse initiale (rendu le mercredi 16 décembre 2026, soutenance le vendredi 18) ne tient plus ; le calendrier de septembre à décembre est gardé ci-dessous pour l'historique, la suite est au tableau « De décembre 2026 à mars 2027 ».

**Statut du rétroplanning (14/10)** : indicatif. L'encadrant n'impose pas de calendrier par semaine ; ce qui compte est de lui faire des retours réguliers. Le code peut donc commencer avant S10, par tickets (description technique § 6.2). Une fois confirmées (décision 1, § 16), les dates de rendu, de soutenance et le gel du code sont fermes.

### Checkpoints avec l'encadrant

- **Quand** : à chaque cours ou TD de projet, et dès qu'une décision structurante est prise entre deux séances.
- **Ce qu'on montre** : les tickets fermés depuis le point précédent ; ce qui est fusionné, en démonstration sur Azrael quand c'est possible ; les décisions prises et les questions ouvertes.
- **Ce qu'on garde** : chaque remarque, et chaque décision prise à l'oral, est consignée le jour même dans [`remarques-jury.md`](remarques-jury.md) : c'est la trace écrite. Un court courriel de confirmation n'est envoyé que pour une décision structurante (une règle du jeu, le périmètre d'un lot, l'architecture).
- **Le schéma de la base** est présenté à l'un de ces points pour validation ; la règle « toute évolution de règle après validation part en lot 4 » s'applique à partir de cette validation.

| Sem. | Dates | Étape | Travail | Jalon |
|---|---|---|---|---|
| S1 | 14–20 sept | 1 | Pitch, règles du jeu, MVP | Validation du pitch |
| S2 | 21–27 sept | 2 | Dépôt Git, `debug.php`, accès Azrael, répartition, ouverture du journal de bord | Environnement opérationnel |
| S3 | 28 sept–4 oct | 3 | Scénarios, arborescence, wireframes (démarrés en S1). Arbitrage A3. 5 défis prototypes | Arbitrage A3 rendu |
| S4 | 5–11 oct | 3 | Doc fonctionnelle annotée, découpage en lots. Validation du lot 1 élargi | **Validation conception fonctionnelle** (orale) |
| S5 | 12–18 oct | 4 | Maquettes lot 1 mobile d'abord (PV et trois états d'accueil en premier), palette et typo avec contrastes, catégories figées sur 15 défis, corpus de références | — |
| S6 | 19–25 oct | 4 | HTML + CSS statiques, **textes d'interface définitifs**, pages légales | **Livraison lot 1 graphique** |
| — | 26 oct–1 nov | — | Vacances : rédaction des 35 défis restants | Bibliothèque de 50 défis |
| S7 | 2–8 nov | 5 | JavaScript lot 1 : sélection, compte à rebours (avec échéance en texte statique). Préparation du schéma BDD | — |
| S8 | 9–15 nov | 5 + 6 | Fin du JS, doc technique, modèle de données | **Livraison JS + schéma BDD validé** (oral) : validation non tenue, replanifiée en janvier 2027 |
| S9 | 16–22 nov | 6 | Implémentation MariaDB, jeu de données de démo reproductible. Recrutement du couple témoin | **Livraison BDD** |
| S10 | 23–29 nov | 7 | PHP : sessions, auth, appairage, tirage | — |
| S11 | 30 nov–6 déc | 7 | PHP : validation, révélation, expiration paresseuse, PV. Test couple témoin (ou S12). Refonte graphique, phase Figma (trames, pistes, design system validé) | **Lot 1 fonctionnel de bout en bout** |
| S12 | 7–13 déc | 7 | Refonte graphique, phase CSS, terminée avant le gel du code. Ensuite seulement, lot 2 si le temps le permet (variable d'ajustement, § 11), sinon consolidation. Audit accessibilité, captures sur appareil réel, sauvegarde BDD et vidéo du parcours | **Gel du code (dimanche 13)** : repoussé à mi-mars 2027 |
| S13 | 14–18 déc | — | Retouches : horloge de démonstration G2 (retours de l'encadrant du 17/12). Les jalons prévus (rendu le 16, soutenance le 18) sont repoussés | — |

### De décembre 2026 à mars 2027

Découpage par mois (décision du 18/12) : sur trois mois, un découpage par semaine se périmerait trop vite. L'état réel, lot par lot, est tenu dans [`etat-avancement.md`](etat-avancement.md) (plan de marche), qui ne fixe aucune date et renvoie ici.

| Période | Travail | Jalon |
|---|---|---|
| 18–31 déc 2026 | Piste documentation et pilotage, hors lot : cadrage, plan de marche, vue d'ensemble, README en point d'aiguillage (#172 à #175) | Vue d'ensemble et plan de marche fusionnés |
| Janvier 2027 | Retouches : mise en service de G2 sur Azrael et répétition sur deux téléphones (#168), autres retours d'usage s'il en vient. Validation du schéma de la base, préalable aux tables du lot 2 | **Retouches terminé** |
| Février – mi-mars 2027 | Lot 2 Gamification : contestation, gages, pénalité doublée, historique (§ 11). Le lot 3 n'entre que si le lot 2 est fini | **Lot 2 fonctionnel de bout en bout** |
| Mi-mars – fin mars 2027 | Gel du code, audit d'accessibilité, captures sur appareil réel, sauvegarde de la base et vidéo du parcours ; rédaction du dossier, recul réflexif, étude de cas portfolio ; répétition de la démo sur deux téléphones, support de soutenance | **Gel du code** (mi-mars), **rendu** (fin mars, date à confirmer) |

### Chemin critique

`Arbitrages (S3) → Conception fonctionnelle (S4) → Schéma validé (S8) → BDD (S9) → PHP (S10–S11)`

Tout retard sur la validation du schéma décale mécaniquement la fin : point de vigilance numéro un. Elle n'a pas eu lieu en S8 : replanifiée en janvier 2027, avant les tables du lot 2. Depuis le 14/10, le code avance par tickets en parallèle de ce chemin (§ 12, statut du rétroplanning).

### Points de vigilance

- **Le gel du code à mi-mars n'est pas négociable.** Les projets étudiants échouent rarement sur le code, souvent sur le dossier écrit dans l'urgence.
- **Aucun contenu repoussé en mars** : textes du lot 2 (gages, contestation) écrits avec leurs écrans, en février.
- **Temps réellement productif** : de janvier à mars, les autres cours et les imprévus en retirent une part ; le lot 2 reste la variable d'ajustement (§ 11).

---

## 13. Risques

| Risque | Gravité | Mitigation |
|---|---|---|
| Modification des règles (dont révélation simultanée) après validation du schéma | Élevée | Arbitrages en S3 ; ce document fait foi ; toute évolution après S8 part en lot 4 |
| Absence de validation intermédiaire, dérive non détectée | Élevée | Journal de bord à chaque jalon, validations orales en S4 et S8 |
| Bibliothèque de défis bâclée | Élevée | Rédaction bloquée sur la semaine de vacances |
| Textes d'interface repoussés en décembre | Élevée | Rédaction définitive en S6 |
| Sous-estimation du temps de rédaction du dossier | Élevée | Gel du code à mi-mars, deux semaines pleines pour l'écrit (§ 12) |
| Retard sur la validation du schéma | Moyenne | Schéma préparé dès S7 |
| Contrainte de point de vue découverte après les 50 défis | Moyenne | 5 prototypes en S3 |
| Démo impossible sans attendre minuit | Moyenne | Jeu de données reproductible montrant expiration et journée blanche (refus et choix manquant) ; écran G2 de démonstration (§ 6.3) ; vidéo du parcours complet avant le gel du code (§ 12) |
| Conflits Git et travail en double | Moyenne | Répartition par écran, branches séparées |
| Plantage en soutenance | Moyenne | Répétition complète sur deux téléphones réels avant le rendu (§ 12) |
| Aucun test hors binôme | Moyenne | Couple témoin testé trois jours avant le gel du code (§ 5, § 12) |
| Accessibilité annoncée mais non vérifiée | Moyenne | Contrastes en S5, audit avant le gel du code (§ 12) |
| Mot de passe oublié rendant un compte inutilisable | Moyenne | Avertissement explicite à l'inscription |
| Concurrence entre un choix et l'annulation à 12 h | Moyenne | Transaction avec verrou, horodatage serveur |
| Lot 1 élargi (PV, éventail) au détriment de la livraison | Moyenne | PV isolés sans conséquences ; animation dégradable ; lot 2 variable d'ajustement |
| Couple jouant uniquement le soir, journées blanches répétées | Moyenne | Choix assumé (§ 4.2), observé avec le couple témoin, analysé en recul réflexif |
| Esquive de la pénalité doublée par le « non » répété ou le choix non fait | Faible | Risque accepté, analysé en recul réflexif |
| Gage sans échéance | Faible | Risque accepté, analysé en recul réflexif |
| Perte de l'hébergement après la soutenance | Faible | Captures, vidéo et sauvegarde avant le gel du code (§ 12) |

---

## 14. Critères de succès

1. Un couple réalise un cycle complet (tirage, choix, attribution, validation) sans intervention technique.
2. L'expiration et la perte de PV fonctionnent et sont démontrables.
3. La démo tourne 5 minutes sans erreur sur deux appareils.
4. Le périmètre livré correspond au périmètre annoncé en S4.
5. Le dossier complet est rendu dans les délais.

Le critère 4 est le plus valorisé : une petite application finie vaut mieux qu'une grande à moitié faite.

---

## 15. Après-projet et portfolio

L'application entrera au portfolio, indépendamment de sa survie fonctionnelle. Cela se prépare pendant le projet.

- **Captures de qualité** avant le gel du code (§ 12) sur appareil réel, avant tout démontage.
- **Dépôt public** avec README : contexte, règles, choix techniques, limites.
- **Compte de démonstration** aux identifiants publics si l'hébergement reste actif.
- **Étude de cas en trois paragraphes** rédigée avant le rendu (§ 12) : le problème, les décisions, ce qui serait fait autrement.
- **Si Azrael est coupé** : export du code, sauvegarde de la base et vidéo de deux minutes du parcours complet, préparés avant le gel du code (§ 12).

---

## 16. Décisions ouvertes

| # | Décision | Échéance | Responsable |
|---|---|---|---|
| 1 | Dates officielles de rendu et de soutenance | Dès communication | Commun |
| 2 | Format et longueur attendus du dossier | Dès communication | Commun |
| 3 | Backend ou API externe autorisés au-delà du périmètre du cours | Dès communication | Commun |
| 7 | Cinq défis prototypes écrits | S3 | Commun |
| 10 | Catégories de défis, déduites des quinze premiers | S5 | Commun |
| 11 | Palette et typographie, contrastes vérifiés | S5 | Commun |
| 12 | Traitement visuel des états d'accueil | S5 | B |
| 13 | Recrutement du couple témoin | Avant le gel du code (§ 12) | A |
| 15 | Devenir de l'hébergement après la soutenance | Avant le rendu (§ 12) | Commun |

**Tranchées le 15/09** : 4 (A1, A2), 6 (A4 et voix), 8 (adresse électronique), 9 (sort des comptes), 16 (0 PV au lot 1), 17 (frontière A / B).

**Tranchées le 16/09** : action « reposer la carte » supprimée ; aucune mention de contestabilité côté destinataire ; régénération du code en B1 ; sortie de la salle d'attente vers le profil ; retour d'A2 et A3 vers A1 · invitation si un code a été reçu (remplacé le 07/12 : voir ci-dessous) ; inscription avec code valide vers B2, sinon B1 avec message d'erreur (remplacé le 06/11 : voir ci-dessous) ; mode démo supprimé ; joueur déjà en duo : connexion vers C1, variante « déjà en duo » de la salle d'attente.

**Tranchées le 14/10** : délai de 15 minutes après 5 échecs en 15 minutes, compté par pseudo et par session ; règles du mot de passe (CNIL, niveau le plus exigeant) et du pseudo (§ 6.6) ; vocabulaire du modèle de données aligné sur le glossaire (§ 7) ; architecture MVC à contrôleur frontal, sans framework (ADR-0001) ; simulation du temps par décalage d'horloge réglé côté serveur (description technique § 3.8) ; rétroplanning indicatif, démarrage du code autorisé, checkpoints réguliers avec l'encadrant (§ 12, décision ouverte n° 18 close) ; arbitrage A3 clos, aucune notification au lot 1, courriel en lot 4 (§ 6.5, décisions ouvertes n° 5 et 14 closes).

**Tranchées le 15/10** : l'identifiant de connexion, unique sans tenir compte des majuscules ni des accents, est séparé du pseudo affiché, libre et non unique, pour que chacun puisse être reconnu de son partenaire par son prénom (§ 6.6, § 7) ; compteur d'échecs par identifiant et par session.

**Tranchées le 16/10** : l'espace est acceptée dans le mot de passe et compte comme caractère spécial, mais refusée en début et en fin (§ 6.6). Références comparées : CNIL 2022-100 (points 8, 22, 41), NIST SP 800-63B rév. 4 (§ 3.1.1.2), OWASP, Microsoft Entra ID, Google ; aucune n'interdit l'espace.

**Tranchées le 06/11** (préparation d'A2, #8) : empreinte Argon2id imposée, sans repli ni limite de 72 octets ; un caractère est un point de code compté après NFC, normalisation appliquée à l'identifiant, au pseudo et au mot de passe ; caractère spécial, caractère de contrôle et espace définis (§ 6.6) ; liste NCSC des mots de passe courants, comparaison sans majuscules ni accents ; identifiant et pseudo comparés au mot de passe sans majuscules ni accents, au-delà de 3 caractères. Référence : NIST SP 800-63B rév. 4 (§ 3.1.1.2, mots propres au contexte) et CNIL 2022-100. Écartée : un pseudo généré depuis l'identifiant, qui révélerait l'identifiant au partenaire (décision du 15/10).

**Tranchées le 06/11** (préparation de B1, #9) : le code d'invitation et son échéance vivent dans `joueur`, la ligne `duo` n'est créée qu'à la formation (§ 7, ADR-0002) ; code de 8 caractères tirés de 32 (A-Z sans I ni O, 2 à 9), saisie normalisée (NFC, séparateurs retirés, majuscules), échéance à 60 minutes ; quatre refus distincts pour la saisie (attente, propre code, expiré, pas valable) et ceux qui comptent dans la limite de 5 (§ 6.6) ; limite par joueur et par session, mêmes règles que la connexion ; formation du duo en une transaction sous verrou des deux joueurs ; code reçu avant authentification conservé en session et prérempli en B1, sans appairage automatique : un lien ne peut pas former un duo à l'insu du joueur (remplace « inscription avec code valide vers B2 » du 16/09) ; essai compté avant d'être vérifié, libéré s'il réussit ; variante « déjà en duo » réservée au lien d'invitation (§ 8.5). Écarté : conserver l'historique des codes pour distinguer « régénéré » et « déjà en duo » de « faux ».

**Tranchées le 06/11** (préparation de B2, #15) : onboarding obligatoire pour les deux joueurs avant l'accueil, recommencé à chaque appairage ; trois règles (défi attribué au partenaire, bascule à 12 h et journée blanche, points de vie et expiration à minuit), « Passer » équivalent au dernier bouton ; colonnes `joueur.onboarding_vu` et `duo.date_activation` (§ 7), la ligne `duo` naissant toujours à la saisie du code (ADR-0002 inchangé) ; verrou d'accès à C1, C2 et C3 tant que les deux n'ont pas fini, variante d'attente vérifiée au chargement avec « Règles complètes » et « Quitter mon duo », barre basse masquée (§ 8.5) ; après un code valide, vers B2 (complète « inscription avec code valide vers B2 » du 16/09, déjà remplacée par la saisie manuelle du code) ; « duo formé après 12 h » calculé sur `date_activation` (§ 4.2) ; retour de B3 vers l'écran d'origine. Écarté : reprise de l'onboarding à l'étape, relance du partenaire (lot 4), gages dans l'onboarding (lot 2).

**Tranchées le 18/11** (préparation de la journée de jeu, #55) : les deux joueurs ont dit oui mais pas les deux choisi avant 12 h, journée blanche pour les deux, sans mission ni perte de PV, même si l'un a choisi (§ 4.2) ; révélation aux deux choix seulement, sans repli à 12 h (§ 4.2) ; statut `annule` de `mission`, terminal, posé à 12 h sur une mission non révélée, sans effet sur les PV ni sur l'exclusion des tirages (§ 4.6, § 7) ; colonne `origine` retirée de `mission` (§ 7) ; écran D2 retiré, variante « un des deux n'a pas choisi » ajoutée à C1 « aucun jeu » (§ 6.5, § 8.3) ; le risque d'esquive de la pénalité doublée couvre le choix non fait (§ 4.2, § 13) ; le défi d'une mission annulée peut revenir dès le lendemain, hors règle des 3 jours (§ 4.6). Remplace le défi aléatoire, la privation de son choix et l'origine de mission du 15/09.

**Tranchées le 01/12** (séance de conception, spec #132) : refonte graphique intercalée entre le lot 1 et le lot 2, en deux phases, Figma puis CSS ; elle reprend la finition graphique du lot 3, les avatars graphiques restent au lot 3 et les initiales du lot 1 sont gardées (§ 11) ; phase CSS terminée avant le gel du code, lot 2 ensuite seulement (§ 12). Écarté : « lot A » et « lot B », « A » et « B » nommant déjà le périmètre A et les colonnes de l'accueil (glossaire).

**Tranchées le 07/12** (#152, #156) : A2 et A3 sans flèche retour ; « Déjà un compte ? » et « Pas encore de compte ? » font passer de l'un à l'autre, le retour vers A1 passe par le navigateur. A1 ne propose que le choix entre A2 et A3, et le code d'invitation reçu est déjà rappelé en tête d'A2 et d'A3 : rien d'utile ne se perd. Remplace le retour d'A2 et A3 vers A1 du 16/09. Sur A2, les règles des champs sont raccourcies en une ligne sous le champ, les critères du mot de passe au-dessus du sien, le détail n'étant nommé que par les erreurs (§ 6.6 inchangé, information sur les mots de passe courants maintenue).

**Tranchées le 17/12** (retours de l'encadrant, spec #165) : l'heure de démonstration ne se règle plus par un décalage écrit dans la configuration, mais par l'écran G2, qui n'existe que si la configuration active la démonstration ; trois moments (prochaine 11 h 59, prochaine 23 h 59, lendemain 9 h), jamais une heure saisie ; le temps n'avance que vers l'avant ; G2 public pendant la démonstration, risque accepté (§ 6.3). Écartés : fuseau horaire réglable (il avance par heures entières), code secret, horloge par duo, bouton « heure réelle » (ADR-0005).

**Tranchées le 18/12** (retours de l'encadrant du 17/12, remarques 17/12-2 et 17/12-3, #172) : rendu repoussé à fin mars 2027 ; lot Retouches inscrit au § 11 ; suite du rétroplanning par mois (§ 12) : documentation et pilotage fin décembre, Retouches en janvier, lot 2 de février à mi-mars, gel du code puis rendu en mars. La documentation et le pilotage forment une piste hors lot. Écarté : un découpage semaine par semaine jusqu'en mars, trop vite périmé.

## 17. Note de fusion

Traçabilité de la version 2.0, utile pour le journal de bord.

**Doublons supprimés** : les deux listes de décisions ouvertes (fusionnées, la question « backend ou API externe » de la V1 avait disparu du complément et a été réintégrée) ; les deux tables de risques (fusionnées et triées par gravité, les deux risques liés à la modification des règles réunis en un seul) ; les mentions répétées du mode démo, de la démo sur deux téléphones, de la contrainte d'unicité, de l'indicateur des trois états et de la rédaction des défis pendant les vacances.

**Contenus du complément intégrés à la V1** : champs et statut du modèle temporel dans le modèle de données ; notifications courriel et push ventilées dans les lots 3 et 4 ; prototypes de défis, textes définitifs, pages légales, couple témoin, audit accessibilité et sauvegardes placés dans le rétroplanning ; jeu de données de démo ajouté à la mitigation du risque « démo impossible ».

**Point de la V1 remplacé** : les « textes d'attente » prévus en S6 deviennent les textes d'interface définitifs.

**Points de la V1 potentiellement modifiés, en attente d'arbitrage** : cycle quotidien (heure de bascule à midi) et cycle de statuts de `mission` (statut `attribue_non_revele`).

### Version 2.1 — 15 septembre 2026

Report des décisions de la séance de conception : modèle temporel et défi aléatoire (§ 4.2, défi aléatoire remplacé en V2.18 par la journée blanche), validation et gages (§ 4.3, 4.5), règles de tirage (§ 4.6), calcul du temps et sécurité (§ 6), modèle de données (§ 7), adresse et voix (§ 8.1, 8.2), principes d'interface (§ 8.5), adresse électronique, CGU et suppression (§ 10), lot 1 élargi (§ 11), risques (§ 13), décisions ouvertes (§ 16). Source détaillée : fiche de décisions de l'étape 1 et inventaire des écrans.

### Version 2.2 — 15 septembre 2026

Comportement à 0 PV au lot 1 (§ 4.4) et frontière A / B sur l'accueil face-à-face (§ 2) tranchés.

### Version 2.3 — 16 septembre 2026

Tirage en éventail : suppression de l'action « reposer la carte », toucher une autre carte suffit (§ 8.5). Contestation : aucune mention côté destinataire sur l'écran du défi reçu (§ 4.3). Deux points ouverts de la séance du 15/09 clos.

### Version 2.4 — 16 septembre 2026

Salle d'attente (§ 8.5) : compte obligatoire, code régénérable par lien discret, sortie par flèche ← vers le profil complet en état « sans duo ».

### Version 2.5 — 16 septembre 2026

Mode démo supprimé du lot 1 (§ 6.4, § 11) : temps de démonstration trop court pour justifier son développement. Le jeu de données reproductible est conservé ; la mitigation du risque « démo impossible » s'appuie désormais sur lui et sur la vidéo du parcours (§ 13). Parcours d'arrivée : retours d'A2 et A3 vers A1 · invitation si code reçu (remplacé en V2.20) ; inscription avec code valide vers B2, sinon B1 avec message d'erreur (remplacé en V2.14 par la saisie manuelle du code, puis en V2.15 par le verrou d'onboarding).

### Version 2.6 — 16 septembre 2026

Joueur déjà en duo (§ 8.5) : connexion vers l'accueil ; variante « déjà en duo » de la salle d'attente, qui invite à quitter son duo pour en rejoindre un autre.

### Version 2.7 — 17 septembre 2026

Suite à l'analyse du lot 1 : état 7 de l'accueil (défi réalisé) ; bascule à 12 h écrite comme choix assumé face à la persona (§ 4.2, § 13) ; code d'invitation valable 60 minutes (§ 6.3, § 7) ; exception des écrans dédiés F2 et F3 à la règle du panneau bas ; onboarding, connexion, lien reçu connecté et vérification au chargement (§ 8.5) ; contestation retirée des événements du lot 1 (§ 8.3).

### Version 2.8 — 17 septembre 2026

Arbitrage des points UX de l'analyse : confirmation en panneau bas et erreur hors délai pour « pas aujourd'hui » (§ 8.5) ; bouton « Passer » dans l'onboarding (§ 8.5) ; surface tactile de 44 × 44 px appliquée à toute zone interactive (§ 9) ; suppression de compte sans ressaisie du mot de passe (§ 10).

### Version 2.9 — 18 septembre 2026

Reprise du zonage Figma suite au retour du professeur sur la lisibilité (§ 8.5) : trois types d'annotation (étiquette in situ, annotation groupée, note d'écran), seuil de huit annotations par cadre, quatre composants partagés annotés une seule fois. Sept cadres fusionnés en notes de variante : C3 · confirmation et réalisé (sur C3 · en cours), C1 · confirmation « pas aujourd'hui » (sur C1 · état 1), C1 · état 7 (sur C1 · état 6), A1 · cas invitation (sur A1 · par défaut), C1 · premier jour de jeu (sur C1 · cas : aucun jeu aujourd'hui, ex-journée blanche), G2 (sur G1, renommé écrans d'erreur). Inventaire des écrans passé en v2.2 (34 → 27 cadres).
