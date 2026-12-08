<?php
// Composant socle de l'accueil — C1 — parcours 2 (journée de jeu) — lot 1 — B. Deux colonnes symétriques, élément commun sous elles, zone d'action pleine largeur.
// Reçoit : $etat (EtatAccueil), $pseudo, $partenaire (pseudo ou null), $pv, $pvPartenaire (null sans partenaire), $defi (carte du jour : défi envoyé à l'état 4, défi reçu découvert à l'état 6, sinon null), $defiEnvoye (StatutMission du défi envoyé une fois révélé, ou null), $jeton. Chaque état de l'accueil est une variante de ce socle (doc technique § 4.2).
// Pseudos en texte-ajuste : la vue écrit leur longueur visible, la feuille en tire la taille (doc technique § 4.5) ; le texte reste entier dans la page.

$nomPartenaire = $partenaire ?? 'ton partenaire';
$modificateur = $etat->modificateur();
// Dès la révélation, la colonne du partenaire porte le statut du défi que le joueur lui a envoyé (spec #60, récit 5).
$statutEnvoye = match ($defiEnvoye) {
    StatutMission::EnCours => 'Défi en cours',
    StatutMission::Valide => 'Défi réalisé',
    StatutMission::Expire => 'Défi expiré',
    StatutMission::Annule => 'Défi annulé',
    // Null ou non révélé : la colonne garde l'état 4.
    null, StatutMission::AttribueNonRevele => 'Défi envoyé',
};
// Statut sous chaque colonne et élément commun, par état. Le statut du partenaire n'est montré qu'une fois sa réponse utile au joueur.
[$statutJoueur, $statutPartenaire, $centre] = match ($etat) {
    EtatAccueil::Question => ['Pas encore répondu', '', 'On joue aujourd\'hui ?'],
    EtatAccueil::AttentePartenaire => ['Oui', 'Pas encore répondu', 'En attente de ' . $nomPartenaire],
    EtatAccueil::ATirer => ['Oui', 'Oui', 'À toi de piocher'],
    EtatAccueil::DefiEnvoye => ['Défi envoyé', 'Oui', 'En attente de révélation'],
    EtatAccueil::DefiRevele => ['Défi envoyé', $statutEnvoye, 'Un défi t\'attend'],
    EtatAccueil::DefiEnCours => ['Défi en cours', $statutEnvoye, 'Ton défi du jour'],
    EtatAccueil::DefiRealise => ['Défi réalisé', $statutEnvoye, 'Défi relevé'],
    EtatAccueil::JourneeBlanche => ['', '', 'Journée blanche'],
    EtatAccueil::JourneeBlancheSansChoix => ['', '', 'Journée blanche'],
    EtatAccueil::PremierJourDemain => ['', '', 'Premier jour de jeu demain'],
};
?>
<section class="socle-c1 socle-c1--<?= $modificateur ?>" aria-label="Aujourd'hui">
    <div class="socle-c1__colonne">
        <?php
        $pseudoInitiales = $pseudo;
        $classesInitiales = 'initiales--joueur socle-c1__initiales';
        require __DIR__ . '/initiales.php';
        ?>
        <p class="socle-c1__pseudo texte-ajuste" style="--longueur: <?= longueurVisible($pseudo) ?>"><?= e($pseudo) ?></p>
        <?php
        $pvJauge = $pv;
        $classesJauge = 'jauge-pv--colonne socle-c1__pv';
        require __DIR__ . '/jauge-pv.php';
        ?>
        <p class="socle-c1__statut"><?= e($statutJoueur) ?></p>
    </div>
    <p class="socle-c1__centre"><?= e($centre) ?></p>
    <div class="socle-c1__colonne">
        <?php
        // Sans partenaire, pas de bulle : l'initiale de « ton partenaire » ne désignerait personne.
        if ($partenaire !== null) {
            $pseudoInitiales = $partenaire;
            $classesInitiales = 'initiales--partenaire socle-c1__initiales';
            require __DIR__ . '/initiales.php';
        }
        ?>
        <p class="socle-c1__pseudo texte-ajuste" style="--longueur: <?= longueurVisible($nomPartenaire) ?>"><?= e($nomPartenaire) ?></p>
        <?php if ($pvPartenaire !== null) {
            $pvJauge = $pvPartenaire;
            $classesJauge = 'jauge-pv--colonne socle-c1__pv';
            require __DIR__ . '/jauge-pv.php';
        } ?>
        <p class="socle-c1__statut"><?= e($statutPartenaire) ?></p>
    </div>
    <div class="socle-c1__action zone-action zone-action--<?= $modificateur ?>">
        <?php if ($defi !== null) {
            $classesCarte = 'carte-defi--resume zone-action__carte';
            require __DIR__ . '/carte-defi.php';
        } ?>
        <?php if ($etat === EtatAccueil::Question): ?>
            <form method="post" action="index.php?ecran=accueil">
                <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                <button class="bouton" type="submit" name="reponse" value="<?= Reponse::Oui->value ?>">Oui, on joue</button>
            </form>
            <?php // « Pas aujourd'hui » est définitif : il passe d'abord par le panneau de confirmation (cadrage § 8.5). ?>
            <a class="bouton bouton--secondaire" href="index.php?ecran=accueil&amp;confirmer=non">Pas aujourd'hui</a>
        <?php elseif ($etat === EtatAccueil::AttentePartenaire): ?>
            <p class="zone-action__message">Recharge la page pour savoir si <?= e($nomPartenaire) ?> a répondu.</p>
        <?php elseif ($etat === EtatAccueil::ATirer): ?>
            <a class="bouton" href="index.php?ecran=tirage">Piocher le défi de <?= e($nomPartenaire) ?></a>
        <?php elseif ($etat === EtatAccueil::DefiEnvoye): ?>
            <p class="zone-action__message">Défi envoyé à <?= e($nomPartenaire) ?>. Ta mission sera révélée dès que <?= e($nomPartenaire) ?> aura pioché la tienne.</p>
        <?php elseif ($etat === EtatAccueil::DefiRevele): ?>
            <?php // Annonce seulement : le défi n'est dévoilé, et la découverte posée, que sur C3 (doc technique § 3.4). ?>
            <p class="zone-action__message">Vous avez tous les deux choisi : <?= e($nomPartenaire) ?> t'a lancé un défi, à relever avant minuit.</p>
            <a class="bouton" href="index.php?ecran=defi-recu">Voir mon défi</a>
        <?php elseif ($etat === EtatAccueil::DefiEnCours): ?>
            <p class="zone-action__message">Ton défi t'attend jusqu'à minuit. Quand tu l'as relevé, déclare-le réalisé sur sa page.</p>
            <a class="bouton" href="index.php?ecran=defi-recu">Voir mon défi</a>
        <?php elseif ($etat === EtatAccueil::DefiRealise): ?>
            <p class="zone-action__message">Défi relevé, bravo. <?= e($nomPartenaire) ?> <?= $defiEnvoye === StatutMission::Valide ? 'a relevé le sien aussi.' : 'a encore jusqu\'à minuit pour relever le sien.' ?></p>
            <a class="bouton bouton--secondaire" href="index.php?ecran=defi-recu">Revoir mon défi</a>
        <?php elseif ($etat === EtatAccueil::JourneeBlanche): ?>
            <p class="zone-action__message">Pas de défi aujourd'hui : l'un de vous deux a dit non, ou n'avait pas répondu à 12 h. Rendez-vous demain matin.</p>
        <?php elseif ($etat === EtatAccueil::JourneeBlancheSansChoix): ?>
            <p class="zone-action__message">[TEXTE À RÉDIGER : journée blanche « l'un de vous n'a pas choisi » — il est midi passé et l'un de vous deux n'a pas pioché le défi de l'autre ; aucun défi aujourd'hui, aucun point de vie perdu. Rendez-vous demain matin.]</p>
        <?php elseif ($etat === EtatAccueil::PremierJourDemain): ?>
            <p class="zone-action__message">Votre duo est prêt, mais il est midi passé : votre premier jour de jeu commence demain. Reviens avant 12 h pour répondre à « On joue aujourd'hui ? ».</p>
            <a class="bouton bouton--secondaire" href="index.php?ecran=regles&amp;origine=<?= ReglesControleur::parametre(OrigineRegles::Accueil) ?>">Règles complètes</a>
        <?php endif ?>
    </div>
</section>
