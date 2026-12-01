# Spec #132 : refonte graphique, phase Figma

Notes d'implémentation de la spec #132 (tickets #133 à #137). Chaque ticket tient sa section à jour.

## Cadrage (#133)

- Livré : cadrage V2.19 (§ 11 ligne « Refonte graphique » et paragraphe du 01/12, § 12 lignes S11 et S12, § 16 « Tranchées le 01/12 ») ; `01-cadrage/remarques-jury.md` v1.2, remarque 01-1.
- **Reste au binôme** : envoyer à l'encadrant le courriel de confirmation du changement de périmètre (cadrage § 12), puis passer 01-1 à « traitée » une fois la PR fusionnée.
- `01-cadrage/doc-fonctionnelle.md` (§ Lots, lot 3) renvoie au cadrage § 11 pour la finition graphique.

## Trames et règle de nommage (#134)

- Livré : `03-conception/trames.md` (19 sections, 8 briques, table de couverture des 28 cadres), doc technique § 2.4 (quatre puces : sections et BEM, jetons sur deux niveaux, nom d'un jeton, jetons dans Figma), inventaire v2.4 (colonne « Sections », contenu renvoyé aux trames).
- Les annotations du zonage se lisent par `get_metadata` (nom des calques texte, coupé vers 50 caractères) ; le texte entier, par `get_design_context` sur le nœud texte seul. Les composants de la bande 00 (`32:2` socle, `94:202` événement, `95:202` carte, `95:213` panneau) nomment déjà leurs calques d'après leurs emplacements.
- Choix de nommage : un bloc existant garde son nom et ses éléments donnent leur nom aux emplacements ; sinon l'emplacement prend le nom de l'annotation. Une section écrite dans un bloc d'écran (`bienvenue`, `onboarding`, `profil`…) reçoit sa classe en mélange BEM à la phase CSS, sans renommage. Piège : `bienvenue__accroche` porte la « promesse » du zonage, l'« accroche » du zonage est `bienvenue__titre`.
- Écarts laissés à la phase CSS : le bouton discret est le bloc `lien` (pas `bouton--discret`) ; `invitation` et `texte-coupe` sont des blocs hors trame ; jauge de PV, initiales et illustrations absentes des vues.
- Emplacement « Origine : choisi / hasard » de la carte (C1 état 5) : retiré avec le défi aléatoire, marqué « à ne pas dessiner » ; le cadre Figma le porte encore.
- La branche `refonte-graphique` part de `e37334d`, avant A4 et l'échéance de C3 : les trames décrivent les vues de `main` (`legal`, `echeance`), absentes de la branche jusqu'à sa remise à niveau.

## Pistes (#135, #136)

## Design system (#137)
