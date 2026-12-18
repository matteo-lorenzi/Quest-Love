# Ticket #173 — Plan de marche : état lot par lot, lisible et accessible

Piste documentation et pilotage (hors lot), remarque de l'encadrant 17/12-3. Suit #172 (note `ticket-172-cadrage-calendrier.md`) ; débloque #175 avec #174.

- Livré : `01-cadrage/etat-avancement.md` refondu en plan de marche (prochaine action, diagramme par lot, tableau lot par lot, jalons hors code) ; feuille de route du README réduite à deux liens ; cadrage § 12 au présent.
- Le document ne fixe aucune échéance : il renvoie au cadrage § 11 et § 12 par ancres (`#11-périmètre-par-lots`, `#12-rétroplanning`). Les dates qu'il garde sont des faits passés (« Fait (07/10) »).
- Diagramme : vertical, un nœud par lot, statut en capitales dans le nœud, `accTitle` et `accDescr`, aucun sous-graphe. La piste hors lot est un nœud isolé, non relié à la chaîne des lots.
- Mettre à jour à chaque PR qui change un statut : nœud du diagramme, `accDescr`, ligne du tableau et compteur « N tickets sur M » doivent dire la même chose.
- Pour #175 : le README garde un titre « Feuille de route » de deux liens ; il entre dans le tableau d'aiguillage. Les jalons hors code ont quitté le README pour ce document.
- Ouvert : statut des textes d'interface définitifs (en retard au 07/12), à confirmer par le binôme.
- Non vérifié par l'agent : rendu du diagramme sur GitHub (à regarder dans la PR).
