# Ticket #174 — Vue d'ensemble du projet pour un lecteur extérieur

Piste documentation et pilotage (hors lot), remarque de l'encadrant 17/12-2 (et 07-3, vision synoptique). Suit #172 ; débloque #175 avec #173.

- Livré : `00-vue-ensemble.md` à la racine, six sections (application, comment on joue, écrans, construction, état, pour aller plus loin), diagramme du parcours principal avec `accTitle` et `accDescr`.
- Aucune règle reformulée en détail : chaque élément du jeu tient en une ligne et renvoie à sa section du cadrage par ancre (§ 1, § 4.1, § 4.2, § 4.4, § 4.5, § 4.6, § 5, § 12). Une ancre casse si le titre de la section change : la revérifier à chaque renommage d'un titre du cadrage.
- Piège : le pitch de la doc technique § 1 dit encore « ou à midi au plus tard » pour la révélation, règle remplacée le 18/11 (cadrage § 4.2). La vue d'ensemble suit le cadrage ; les pitchs de la doc technique § 1 et de la doc fonctionnelle sont corrigés dans ce ticket (correction de coquille, sans ligne de version).
- Vocabulaire : A1 est nommé « écran d'entrée » (glossaire), pas « accueil public » comme dans l'inventaire ; « défi », pas « défi du jour » ; « tiré au sort », pas « pioche ».
- Pour #175 : le tableau d'aiguillage du README pointe vers `00-vue-ensemble.md` en premier (« comprendre le produit ») ; la section 6 de la vue d'ensemble renvoie à l'ancre `README.md#où-trouver-quoi` : la remplacer par l'ancre du nouveau tableau d'aiguillage.
- Non vérifié par l'agent : rendu du diagramme sur GitHub (syntaxe `A --> B & C`).
