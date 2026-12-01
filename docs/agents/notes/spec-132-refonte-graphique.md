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

## Pistes (#135, #136)

- Livré (tour 1) : page Figma « Pistes » (`164:142`) : collections de variables, 22 composants (16 des 19 sections, 6 des 8 briques), trois rangées de six vitrines et une rangée mélangée.
- **Siège Figma** : l'écriture par `use_figma` fonctionne malgré le siège « View » affiché (testé le 01/12) ; le plan accepte trois modes par collection. La remarque de la spec (passer en « Full » avant ce ticket) ne bloque donc pas.
- **Variables** (65, toutes avec code syntax Web `var(--chemin-avec-tirets)` et des scopes explicites) :
  - `Primitifs` (1 mode « Valeur », scopes vides) : couleurs nommées d'après la valeur (`couleur/creme`, `couleur/bleu/electrique`, `couleur/brun/a45` pour un brun à 45 % d'opacité…).
  - `Couleur`, `Typographie`, `Forme` : sémantiques, un mode par piste (« Fournée », « Galet », « Affiche »). Les couleurs pointent vers un primitif ; tailles, graisses, rayons, bordures, ombre et espaces portent la valeur brute (doc technique § 2.4, sémantique sans primitif). Les noms de `base.css` restent valides : `couleur/texte`, `couleur/fond`, `couleur/accent`, `couleur/discret`, `couleur/trait`, `police`, `espace/1` à `espace/5`.
  - Typographie : `police`, `police/titre`, `police/etiquette` (FONT_FAMILY), `graisse/*` (FONT_WEIGHT numérique, lié au texte par `fontWeight`), `taille/1` à `taille/6`. Une graisse n'est valable que si chaque police de chaque mode l'a : Bagel Fat One n'a que 400.
  - Forme : `rayon/1` à `rayon/4`, `bordure/1` et `bordure/2` (épaisseur de trait), `ombre/1/y` et `ombre/1/flou` (avec `couleur/ombre`, une ombre se lie champ par champ), `espace/1` à `espace/5`.
  - Figma accepte qu'un chemin soit à la fois variable et groupe (essai jetable : `couleur/texte` et `couleur/texte/discret`) ; le fichier n'a que `couleur/discret`, nom de `base.css`.
- **Les trois pistes** (cartouche sur chaque rangée, références du corpus `03-conception/references/notes.md`) :

| Piste | Rangée | Parti | Références |
|---|---|---|---|
| 1 · Fournée | `171:285` | chaleureuse à ombres pleines : crème, brun, rose, orange ; contour épais, ombre pleine décalée sans flou ; Bagel Fat One + Outfit | `cartes/dunkly-cartes-box`, `typo/dunkly-titres-bagel`, `ambiance/dunkly-accueil`, `ambiance/aptivo`, `jauges/mobbin-duolingo-exercice-difficile` |
| 2 · Galet | `171:527` | douce et ronde : coquille, sauge, vert sapin, mandarine ; très arrondie, ombre floue, contours à peine marqués ; Fraunces + DM Sans | `cartes/mobbin-atoms-carte-habitude`, `jauges/mobbin-atoms-barre-progression`, `ambiance/{31A3161F…}` (Mello), `panneaux/mobbin-atoms-panneau-continuer`, `jauges/sleeping` |
| 3 · Affiche | `171:819` | vive et graphique : bleu électrique, vermillon, gris clair, noir ; angles droits, filets, aucune ombre ; Archivo Black + IBM Plex Mono | `ambiance/poster`, `typo/typo-2`, `ambiance/sonori`, `panneaux/nexxar-liste-active`, `ambiance/bleu-color` |

- **Vitrines** (390 × 844, dans l'ordre A1, B1, C1 état 6 avec panneau ouvert, C2 carte piochée, D1, F1 avec duo) : Fournée `171:293`, `171:313`, `171:349`, `171:417`, `171:457`, `171:485` ; Galet `171:535`, `171:555`, `171:591`, `171:659`, `171:699`, `171:727` ; Affiche `171:827`, `171:847`, `171:883`, `171:951`, `171:991`, `171:1019` ; mélange (`172:830`) `172:838` à `172:861`.
- **Combiner** : les modes se posent sur le cadre de la rangée (ou d'une vitrine), un par collection : panneau Appearance, ou `setExplicitVariableModeForCollection`. Ce que les variables ne changent pas passe par la propriété `style`, outil de comparaison des pistes hors trames et sans modificateur BEM, à retirer au design system (#137) une fois la piste retenue : (`fournee`, `galet`, `affiche`) de `jauge-pv`, `carte-defi` et `illustration`. La rangée « Mélange · exemple » est une copie de la piste 1 où seuls ces modes (Couleur Fournée, Typographie Affiche, Forme Galet) et ces propriétés ont changé : aucun calque retouché. Pour régler `style` par script, changer d'abord l'instance la plus externe puis relire l'arbre : une `carte-defi` qui change de variante remplace son `illustration`.
- **Composants** (cadre `168:142`, sous les rangées) : `bouton` `168:149`, `champ` `168:150`, `echeance` `168:154`, `initiales` `168:162`, `jauge-pv` `168:293` (style × pv 5 à 1), `illustration` `168:312`, `carte-defi` `169:237` (style × etat `defaut`, `resume`, `cachee`), `entete-ecran` `169:244`, `navigation` `169:259`, `presentation` `169:260`, `message-attente` `169:279`, `code-invitation` `169:290`, `formulaire` `169:304`, `panneau-confirmation` `169:311`, `carte-duo` `169:322`, `identite` `169:323`, `liste-liens` `169:327`, `zone-sensible` `169:337`, `zone-action` `170:239`, `socle-c1` `170:293`, `eventail` `170:362`, `bloc-evenement` `170:396`. Seuls les états des vitrines sont dessinés (`socle-c1` et `zone-action` en `etat=defi-en-cours`, `eventail` en `etat=pioche`, `bloc-evenement` en `variante=expire`, `carte-duo` en `variante=texte`).
- Calques hors trames, qui ne font que ranger : `colonnes` (socle-c1), `places` (eventail), `corps` (carte-defi affiche), et les calques internes des briques (`libelle`, `saisie`, `valeur`, `lettre`, `forme`, `chiffre`, `unite`, `dos`). Les textes de cartouche sont en Inter, hors variables : ce sont des notes, pas le design system.
- **Points de vie** (cadrage § 8.5) : chaque style de jauge porte un chiffre, et un point perdu change de forme (rond creux, segment plus court, bloc en contour), pas seulement de couleur.
- Ouvert pour #136 : sections `etape-onboarding`, `regle` et `texte-legal` non dessinées (aucune vitrine ne les porte) ; contrastes non mesurés (à faire sur la piste retenue, cadrage § 9) ; `zone-erreur`, `progression` et les autres états de section ne sont pas dessinés ; la casse capitale de la piste Affiche (titre et étiquette de `carte-defi`) est une propriété de calque, pas une variable.

## Design system (#137)
