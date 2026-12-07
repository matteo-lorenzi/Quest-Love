# Notes d'implémentation — ticket #156, retrait de la flèche retour (A2, A3)

Ticket isolé, sans spec parente. Décision du binôme du 07/12, consignée au cadrage V2.20 (§ 16), qui remplace le retour d'A2 et A3 vers A1 du 16/09.

Livré : A2 et A3 en `entete-ecran--sans-retour` ; commentaire de `.entete-ecran__retour` (liste des écrans) dans `composants.css` ; cadrage V2.20 ; inventaire des écrans (lignes A2, A3) ; trames (variantes d'`entete-ecran`) ; Figma de zonage, cadres A2 et A3 (page « Quest & Love — Zonage »).

- La flèche reste sur A4, B1, B3, F1, F2, F3 : seuls A2 et A3 ont un lien alternatif qui la remplace.
- Figma : rectangle « Retour ← » retiré des deux cadres ; annotation d'en-tête d'A2 réécrite (« En-tête sans retour : liens A2 ⇄ A3 (cadrage § 16) ») ; note grisée d'A3 mise à jour. Pas d'écran A2 ni A3 sur les pages Pistes et Design system. La variante invitation partage le même cadre (« même zonage avec ou sans invitation »).
- Vérifié (Playwright via `scripts/recette`, 390 px, avec et sans JavaScript, avec `&code=`) : aucune flèche, `h1` conservé, rappel du code d'invitation présent, premier arrêt au clavier sur le premier champ, « Déjà un compte ? » mène à A3, « Pas encore de compte ? » à A2, le retour du navigateur fonctionne.
- Cadrage en V2.20 et non V2.16 comme l'écrivait le ticket : la V2.16 existait déjà (12/11), la numérotation du ticket était périmée.
- Tests de vue : `InscriptionVueTest::testEnTeteSansRetour` et `EntreeDuoVueTest::testConnexionZonesDErreur` vérifient le modificateur `--sans-retour`, l'absence de flèche et le lien alternatif, comme ceux de C1 et F1.
- Limite connue : un visiteur renvoyé sur A3 par le routeur (écran protégé, compte supprimé) ne revient pas à A1 par le retour du navigateur, qui le ramène à l'écran protégé ; A1 ne s'atteint alors que par la barre d'adresse. Après un échec de connexion, la redirection ajoute une entrée A3 à l'historique : deux retours pour A1. À soumettre à l'encadrant avec la décision.
- Reste : signaler le changement à l'encadrant au prochain point (cadrage § 12, retours réguliers).
