# Quest & Love — Suivi des remarques de l'encadrant et du jury

> Toutes les remarques reçues de l'encadrant (Yannis Delmas) et, à terme, du jury : par courriel, en cours ou en soutenance. Chaque remarque est datée, rattachée à sa source et suivie jusqu'à sa résolution.
> Ce document ne fixe aucune règle : une remarque qui change une règle est d'abord reportée dans le cadrage, puis marquée « traitée » ici avec le renvoi.
>
> **Version 1.5 — 18 décembre 2026.** Remarques 17/12-2 et 17/12-3 traitées (vue d'ensemble, plan de marche, README en point d'aiguillage) ; 07-3 traitée par la vue d'ensemble.
> Version 1.4 du 18 décembre 2026 : retours de l'encadrant du 17/12 sur la vision globale et le pilotage (17/12-2, 17/12-3).
> Version 1.3 du 17 décembre 2026 : retours de l'encadrant du 17/12 sur l'horloge de démonstration.
> Version 1.2 du 1er décembre 2026 : décision du 01/12 sur la refonte graphique.
> Version 1.1 du 14 octobre 2026 : réponses du cours du 14/10 ; remarques 07-2 à 07-4 retenues pour les prochains projets.
> Version 1.0 du 14 octobre 2026 : remarques des courriels du 17/09, du 18/09, du 07/10 et du 12/10/2026.

## Comment tenir ce document

- **Le jour même** : toute remarque reçue est ajoutée, par écrit ou de mémoire après un cours (préciser « oral »).
- **Statuts** : _ouverte_ (rien n'est fait), _en cours_ (un travail ou une réponse est engagé), _traitée_ (le document ou le code qui y répond est fusionné dans `main`) ; _retenue_ (enseignement noté pour les prochains projets, sans modification de celui-ci : la remarque n'est plus bloquante).
- **Réponse** : toujours un renvoi vers l'endroit qui traite la remarque (section, ADR, demande de fusion), jamais une recopie.
- Les points positifs sont gardés aussi : ils indiquent ce qu'il ne faut pas défaire et servent d'arguments en soutenance.

## Synthèse

| Statut | Nombre |
|---|---|
| Ouvertes | 0 |
| En cours | 4 |
| Traitées | 20 |
| Retenues pour les prochains projets | 2 |

Aucune remarque n'est bloquante. Deux remarques du 07/10 sur les maquettes (07-2, 07-4) sont retenues comme enseignements pour les prochains projets, sans être intégrées à celui-ci (décision du binôme du 14/10) ; la troisième, 07-3, est traitée le 18/12 par la vue d'ensemble.

## Courriel du 17/09/2026 — maquettes de zonage

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 17-1 | Malentendu possible sur ce qu'est une maquette fonctionnelle ; exemples fournis (gestion des variantes, indications en organigramme). | Traitée | Reprise du zonage du 18/09 : cadrage V2.9, inventaire des écrans v2.2. |
| 17-2 | Maquettes peu lisibles : beaucoup de cadres gris qui ne prennent sens qu'avec la flèche. Une seule annotation avec une petite liste suffit souvent ; un élément actif important (bouton) s'indique directement dessus. | Traitée | Reprise du zonage du 18/09 (inventaire v2.2). |
| 17-3 | Une variante ou un popover se note par une simple annotation, sans vue dédiée, surtout pour des boîtes de dialogue standard. | Traitée | 34 cadres ramenés à 27 ; variantes notées sous le cadre concerné (inventaire v2.2, doc fonctionnelle § Maquettes et écrans). |
| 17-4 | Beaucoup de situations, donc beaucoup de vues : mettre les vues principales dans le document et renvoyer aux autres par lien (Figma ou PDF), en s'assurant que l'outil de développement peut y accéder. | En cours | Doc fonctionnelle : un lien Figma par écran. Reste à vérifier l'accès de l'outil de développement au Figma [à vérifier] ; lié à 07-3 (vue synoptique). |
| 17-5 | La description technique sera volumineuse : la chapitrer, favoriser lecture et navigation, la découper si besoin. Objectif : permettre d'implémenter et de faire évoluer le produit ; viser la lisibilité et la maintenabilité. | Traitée | Doc technique chapitrée avec sommaire ; modèle de données en annexe ; décisions d'architecture dans `docs/adr/`. À surveiller : la doc technique grossit (V1.2). |

## Courriel du 18/09/2026

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 18-1 | Envoyer l'état de la documentation, notamment le scénario utilisateur, pour des conseils plus pertinents sur les maquettes. | Traitée | Documentation envoyée avant le 06/10 (réception confirmée par l'encadrant). |

## Courriel et cours du 07/10/2026 — validation de la conception

Points positifs relevés : le projet est clair ; le MVP est bien décrit et la rubrique « ce que l'application n'est pas » est appréciée ; les règles sont claires et pas trop lourdes.

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 07-1 | (Oral) Architecture MVC attendue, « pensée entité et vue ». | Traitée | ADR-0001 ; doc technique V1.1 puis V1.2, § 2. |
| 07-2 | Schéma de navigation pas toujours clair (plusieurs sorties de F1) ; le relier au scénario d'utilisation, en langage d'organigramme (Mermaid possible). | Retenue | Décision du binôme (14/10) : non intégrée au projet, retenue pour les prochains. Enseignement : relier chaque sortie d'écran à une étape du scénario, et la tracer en organigramme. |
| 07-3 | Maquettes lisibles dans l'ensemble, mais pas de vision synoptique. | Traitée | Retenue le 14/10 pour les prochains projets, puis traitée le 18/12 avec 17/12-2 : [vue d'ensemble](../00-vue-ensemble.md) § 3, parcours principal avec les codes d'écran (#174). Enseignement gardé : prévoir dès le départ une planche d'ensemble des écrans. |
| 07-4 | Statut des maquettes un peu intermédiaire entre maquette fonctionnelle et maquette graphique. | Retenue | Décision du binôme (14/10) : non intégrée au projet, retenue pour les prochains. Enseignement : annoncer le statut d'une maquette (fonctionnelle ou graphique) et s'y tenir. |
| 07-5 | Ajouter les codes d'écran dans la répartition en lots. | Traitée | Doc fonctionnelle V1.1, § Lots ; doc technique § 5 (PR #1). |
| 07-6 | Le lot 1 est accessible ; reste à voir comment effectuer ou simuler la gestion du temps. | Traitée | Doc technique V1.2, § 3.8 (horloge unique, décalage de démonstration réglé côté serveur) ; doc fonctionnelle § Lots (PR #1). Le courriel mentionne « une utilisation de SAI » [à vérifier : sens du sigle]. |

## Courriel du 12/10/2026 — questions techniques avant le code

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 12-1 | Les MVC vont souvent avec des frameworks (ORM, gabarits) qui ne convergent pas toujours avec les bonnes pratiques du web : confirmer que le binôme assume cet écart avec les objectifs du cours. | En cours | ADR-0001, section « Un MVC sans framework » ; confirmation orale à donner au cours du 14/10. |
| 12-2 | Tests acceptés, à condition que tout soit accessible à l'encadrant. | Traitée | Doc technique § 6.4 ; l'encadrant a accès au dépôt GitHub (14-1). |
| 12-3 | Développement local possible, mais intérêt discutable : trois bases à maintenir synchronisées. | Traitée | Doc technique § 6.3 : une seule source (`sql/`), bases locales reconstructibles en une commande, garde-fou contre l'effacement d'Azrael. |
| 12-4 | `.htaccess` pris en compte sur Azrael. | Traitée | Doc technique § 1.1, § 6.1 ; ADR-0001. |
| 12-5 | Pas d'accès SSH en l'état ; discutable s'il est justifié, mais refus maintenu si une IA lance des commandes sur des machines personnelles avec les clés d'accès. | Traitée | Doc technique § 1.1, § 6.1 : déploiement par SFTP, tests et bases en local. **Contrainte à respecter** : aucune clé d'accès à Azrael confiée à un outil d'IA. |
| 12-6 | Démarrage du code avant la validation du schéma : à discuter au cours. | Traitée | Pas de calendrier imposé, démarrage autorisé (14-3) ; cadrage § 12 et § 16. |
| 12-7 | Code aussi léger et simple que possible, pour la maintenabilité et l'évolutivité ; BEM approuvé, surtout avec un design system. | Traitée | Doc technique § 2.4 (HTML sémantique, BEM, garde-fou de simplicité), § 4.5. |

## Cours du 14/10/2026 (oral, rapporté par Matteo)

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 14-1 | L'encadrant a accès au dépôt GitHub. | Traitée | Doc technique § 6.4 ; ferme 12-2. |
| 14-2 | L'outil d'administration de base sur Azrael est phpMyAdmin. | Traitée | Doc technique § 6.3. |
| 14-3 | Il n'y a pas vraiment de planning à suivre : le plus important est de faire des retours réguliers (checkpoints) aux enseignants. | Traitée | Cadrage § 12 (statut du rétroplanning, checkpoints) et § 3 (schéma présenté à un checkpoint) ; ferme 12-6. |

## Séance de conception du 01/12/2026 (décision du binôme)

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 01-1 | Changement de périmètre de lot : la refonte graphique s'intercale entre le lot 1 et le lot 2, en deux phases (Figma, puis CSS) ; elle reprend la finition graphique du lot 3, les avatars graphiques y restent. La phase CSS se termine avant le gel du code du dimanche 13 décembre ; le lot 2 ne passe qu'ensuite. | En cours | Cadrage V2.19, § 11, § 12 et § 16 ; spec #132. Courriel de confirmation à l'encadrant à envoyer (cadrage § 12, décision structurante). |

## Retours de l'encadrant du 17/12/2026

| # | Remarque | Statut | Réponse |
|---|---|---|---|
| 17/12-1 | Régler l'heure de démonstration autrement que par un décalage écrit dans la configuration du serveur, par exemple « changer l'heure avec le fuseau horaire plutôt qu'un décalage ». | En cours | Spec #165 : écran G2, réglable depuis un téléphone quand la configuration active la démonstration ; ADR-0005, doc technique § 3.8, cadrage § 6.3. Le fuseau n'est pas passé en réglage : les fuseaux avancent par heures entières, l'heure obtenue dépendrait donc de la minute réelle (« 23 h 59 » ne tomberait juste qu'une minute par heure) ; ADR-0005, options écartées. |
| 17/12-2 | Pas de vision globale du projet : expliquer simplement les éléments de l'application, « comme si on devait le vendre à un fournisseur » ; un document récapitulatif et synoptique, qui serve de point d'aiguillage vers chaque type de documentation. | Traitée | [Vue d'ensemble](../00-vue-ensemble.md) (#174) et [README](../README.md) en point d'aiguillage, classé par besoin (#175) ; traite aussi 07-3. |
| 17/12-3 | Côté gestion de projet, pas de plan de marche : on ne voit ni ce qui est fait ni ce qui reste à faire. | Traitée | Cadrage V2.22, § 11 et § 12 (#172) ; [plan de marche](etat-avancement.md) (#173). |

## Questions de jury anticipées

Réponses courtes à préparer pour la soutenance, chacune adossée à un document.

| Question probable | Réponse en une phrase | Où |
|---|---|---|
| Pourquoi un MVC sans framework ? | Le cours exclut toute bibliothèque ; nous avons gardé le découpage du MVC, qui rend le code testable, sans les outils qui éloignent des bonnes pratiques du web. | ADR-0001 |
| Comment démontrez-vous minuit sans attendre minuit ? | L'heure est lue une seule fois par requête ; pendant une démonstration activée par la configuration, l'écran G2 l'avance jusqu'à 11 h 59, 23 h 59 ou le lendemain 9 h, jamais en arrière, et les tests imposent l'heure de leur choix. | Doc technique § 3.8 ; ADR-0005 |
| Pourquoi pas de tâche planifiée ? | Azrael n'en propose pas ; le rattrapage au chargement de page rejoue les échéances manquées, et deviendrait un script planifié sans changer sa logique. | Doc technique § 3.2, § 7 |
| Pourquoi ces règles de mot de passe ? | Nous suivons la CNIL, référence française pour un projet soumis au RGPD, au niveau le plus exigeant ; la norme américaine NIST préfère la longueur sans règle de composition, écart connu et assumé. | Cadrage § 6.6 |
| Que se passe-t-il si un joueur oublie son mot de passe ? | Le compte est perdu, choix assumé de minimisation des données (aucune adresse électronique) ; l'avertissement à l'inscription et le copier-coller pour les gestionnaires de mots de passe en sont la contrepartie. | Cadrage § 6.6, § 10 |
| Deux téléphones sur le même compte ? | C'est le cas normal de la démonstration : unicités en base et verrou dans le rattrapage empêchent toute double pénalité. | Cadrage § 6.7 ; doc technique § 3.2 |
