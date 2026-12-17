# Notes d'implémentation — spec #165, horloge de démonstration (G2), lot Retouches

## Ticket #166 — écart en base, démonstration activée par la configuration

- Livré : table `horloge_demonstration` (`sql/schema.sql`, une ligne : clé `id` = 1 tenue par une contrainte CHECK) et `sql/evolution-2026-12-17.sql` (même définition, à importer sur Azrael, #168) ; `HorlogeDemonstrationDepot` (`lireEcart`, `enregistrer`) ; `HorlogeDemonstrationService::heureDuJeu` ; `app/public/index.php` ; `app/vues/gabarits/pied.php` ; `Vue::signalerHeureSimulee` ; `config.exemple.php` (`HORLOGE_DEMONSTRATION`) ; `scripts/servir.sh` ; tests `HorlogeDemonstrationServiceTest` et deux cas de `SchemaTest`.
- Configuration : `HORLOGE_DEMONSTRATION` (booléen). `index.php` la lit par `defined()` : un `config.php` antérieur, sans la constante, vaut « désactivée » au lieu d'une erreur fatale. `HORLOGE_DECALAGE` n'est plus lu nulle part : le binôme peut le retirer de son `config.php` local et de celui d'Azrael.
- Ordre dans `index.php` : `HORLOGE_SERVEUR_LOCAL` (posée par `servir.sh --decalage` via `auto_prepend_file`, recette comprise) prime ; sinon l'écart en base si la démonstration est active. Les deux cas appellent `Vue::signalerHeureSimulee($maintenant)`, que `Vue::rendre` passe au pied en `$heureSimulee` (null hors démonstration). La mention montre l'heure simulée au format de G2 (`jourEtHeure`, revue #165).
- L'écart s'ajoute à l'horodatage (`setTimestamp`), en secondes réelles : c'est une durée. Le calendrier (`modify`) ne sert qu'au calcul de la cible, au ticket #167.
- Pour #167 : `enregistrer($ecart, $reelle)` écrit l'heure réelle du réglage, pas l'heure simulée. Corrigé au #167 : le dépôt garde le plus grand écart (`GREATEST`), pour que deux réglages simultanés ne fassent pas reculer l'heure ; le service tient toujours la règle pour un réglage seul.
- Démonstration activée sans toucher à `config.php` (agent) : `bash scripts/servir.sh --demo` (retouches d'outillage), qui pose `HORLOGE_DEMONSTRATION_LOCALE` par `auto_prepend_file` ; `index.php` la lit comme `HORLOGE_DEMONSTRATION = true`. Constante dédiée parce que `config.php` (et celui de la CI, tiré de l'exemple) définit déjà `HORLOGE_DEMONSTRATION` : la poser deux fois ne donnerait qu'un avertissement au journal.
- Vérifié dans le navigateur (375 px, `lea`) : écart de 8 h 49 écrit en base, démonstration active : C1 et le pied « (17/12/2026 23:51) » à 15 h 02 réelles, « 23:52 » au rechargement une minute plus tard ; démonstration désactivée : pas de mention, écart ignoré. Recette (9 h et 14 h) conforme.
- MySQL : le service `wampmysqld64` refuse de démarrer depuis l'agent ; `mysqld.exe --defaults-file=…/my.ini --console` lancé à la main (piège déjà noté dans `docs/agents/verifier-un-ecran.md`).

## Ticket #167 — G2, trois boutons, le temps n'avance que vers l'avant

- Livré : G2 `HorlogeDemonstrationControleur` + `vues/ecrans/g2-horloge-demonstration.php` (route `horloge`, publique) ; énumération `MomentDemonstration` (`lire` refuse tout sauf `midi`, `minuit`, `lendemain`) ; `HorlogeDemonstrationService::regler` ; pied de page en lien vers G2 ; ADR 0005 ; cadrage § 6.3 ; doc technique § 2.2, § 2.3, § 3.8, § 5 (section « Lot Retouches », cases à recocher par #168) ; inventaire (G2) ; remarques de l'encadrant (17/12-1).
- `regler(moment, $reelle)` reçoit l'heure réelle, comme le dit la spec (corrigé à la revue) : le routeur la passe en troisième argument au constructeur du contrôleur, que seul G2 déclare. Le service en tire l'heure du jeu, ne rend rien ; l'heure réelle part en `date_reglage`.
- Ouverture de G2 : `Routeur::traiter($pdo, $maintenant, $reelle, $demonstration)`, les quatre obligatoires (hors démonstration, `$reelle` = `$maintenant`). `index.php` ne met `$demonstration` à vrai que dans la branche de l'écart en base : sous `HORLOGE_SERVEUR_LOCAL` (servir.sh, recette), G2 reste fermée et le pied n'est pas un lien (`Vue::signalerHeureSimulee($maintenant, $reglable)`, `$horlogeReglable` dans le pied).
- Piège trouvé en vérifiant : l'inactivité de session (2 h) se mesurait sur l'heure du jeu, donc chaque réglage déconnectait les deux joueurs. Le routeur la mesure maintenant sur `$reelle` (étape 2).
- « Lendemain 9 h » juste après minuit simulé (étape 4 puis 5 du déroulé) vise le surlendemain de la journée jouée : la date simulée est déjà le jour suivant. Conforme à la spec ; à dire en soutenance, ou passer par « Lendemain 9 h » avant minuit.
- La recette ne joue pas G2 (voir le TODO(simplif) des retouches d'outillage ci-dessous). Vérifié à la main dans deux contextes à 375 px (`lea`, `tom`), démonstration activée à l'époque par un `auto_prepend_file` posé à la main (aujourd'hui `servir.sh --demo`) : Lendemain 9 h → les deux répondent oui et tirent ; 11 h 59 → 12 h 00 une minute plus tard ; 23 h 59 → D1 « défi expiré », 3 PV chacun ; Lendemain 9 h → C1 question ; moment inconnu refusé (message), POST sans jeton en 403 ; un seul lien vers G2 par page.
- Pour #168 : importer `sql/evolution-2026-12-17.sql` sur Azrael, poser `HORLOGE_DEMONSTRATION` dans son `config.php` (et retirer `HORLOGE_DECALAGE`), recocher la section « Lot Retouches » du § 5 et passer G2 à ✅ dans l'inventaire si le Figma est zoné.

## Revue de la branche d'intégration (165-revue)

- `HorlogeDemonstrationDepot::lireEcart` en requête préparée ; G2 en `entete-ecran--sans-retour` comme A2, A3, C1.
- Un seul format de l'heure simulée, « jeudi 17/12 à 23 h 59 » : fonction `jourEtHeure` de `Vue.php` (par `JourneeService::enHeureDeParis`), lue par G2 et par `Vue::rendre` pour le pied, qui reçoit désormais du texte et non un `DateTimeImmutable`.
- `RouteurTest` rend `$_SESSION`, `$_GET`, `$_POST`, `REQUEST_METHOD` après chaque test. Un test qui passe par `Vue::rendre` doit refermer le tampon que `rendre` laisse ouvert (`while (ob_get_level() > $niveau)`), jamais `Vue::viderTampons`, qui fermerait celui de PHPUnit.
- Inchangé, décision laissée au binôme : le calcul de « Lendemain 9 h » juste après minuit simulé.

## Retouches d'outillage (rétro du lot, branche retouches-outillage)

- Livré : `scripts/servir.sh --demo` ; `index.php` (lecture de `HORLOGE_DEMONSTRATION_LOCALE`) ; `scripts/tester.sh` étape 1 (noms des constantes de `config.php` comparés à l'exemple, avertissement seulement) ; `scripts/verifier.sh` contrôle 17 (`->query(` refusé dans `app/modeles/depots/`) et `DefiDepot::tous` en requête préparée ; doc technique § 2.4, § 3.8, § 6.4 ; `AGENTS.md` ; `app/modeles/GOTCHAS.md` ; `docs/agents/verifier-un-ecran.md`.
- `tester.sh` signale désormais `HORLOGE_DECALAGE` tant qu'il reste dans le `config.php` du dossier principal : à retirer (voir #168).
- TODO(simplif): la recette ne joue pas G2. Essayé : un troisième passage de `recette.sh` (`demonstration`, `servir.sh --demo`) avec le scénario `{ cadre: 'G2', etapes: [{ url: '?ecran=horloge', attendu: '.horloge-demonstration' }] }` ; il trouve un écart réel de G2, le titre « Horloge de démonstration » déborde de 49 px à 200 % (le mot « démonstration » ne tient pas en 195 px, `entete-ecran__titre` sans `texte-ajuste`). Corriger le titre de G2 dans un ticket d'écran, puis ajouter ce passage et ce scénario.
## Titre de G2 ajusté

- Livré : titre « Horloge de démonstration » de G2 en `texte-ajuste` (`longueurMot`, 13 caractères), règle `.entete-ecran__titre.texte-ajuste` de `composants.css` (police de texte, `--chasse-texte`, `--taille-5` au plus, plancher `--taille-4`) ; doc technique § 4.5. Il débordait de 49 px à 200 % (« démonstration » à la taille par défaut du h1).
- Vérifié dans le navigateur (servir.sh, démonstration active par la configuration) : 390 px, 25,5 px sur une ligne ; 200 %, 16 px sur deux lignes, sans débordement.
