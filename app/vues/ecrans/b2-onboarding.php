<?php
// Vue de l'onboarding — B2 — parcours 1 (appairage) — lot 1 — A.
// Reçoit de OnboardingControleur : $attente ; variante d'attente : $pseudo (celui du joueur) et $partenaire (pseudo ou null) ;
// sinon $regle (titre et texte), $titres (titres de toutes les règles, dans l'ordre), $etape (à partir de 1) et $total.
// Aucune barre de navigation : seules sorties, continuer ou passer (variante d'attente : règles complètes ou quitter le duo).
?>
<?php if ($attente): ?>
<main class="onboarding etape-onboarding etape-onboarding--attente">
    <?php // Titre en texte ajusté (§ 4.5), réglé sur son mot le plus long : le pseudo du partenaire, quand il est long. ?>
    <?php $titreAttente = 'En attente de ' . ($partenaire ?? 'ton partenaire'); ?>
    <h1 class="onboarding__titre texte-ajuste" style="--longueur: <?= longueurMot($titreAttente) ?>"><?= e($titreAttente) ?></h1>
    <?php
    $pseudoDuo = $pseudo;
    $partenaireDuo = $partenaire;
    require __DIR__ . '/../composants/carte-duo.php';
    ?>
    <p class="onboarding__texte">Tu as fini les règles. Dès que ton partenaire aura fini les siennes, le jeu s'ouvrira : recharge cette page pour le savoir.</p>
    <a class="bouton etape-onboarding__action" href="index.php?ecran=regles&amp;origine=<?= ReglesControleur::parametre(OrigineRegles::Onboarding) ?>&amp;etape=attente">Règles complètes</a>
    <p class="etape-onboarding__quitter"><a href="index.php?ecran=quitter-duo&amp;origine=<?= QuitterDuoControleur::parametre(OrigineQuitterDuo::Onboarding) ?>">Quitter mon duo</a></p>
</main>
<?php return; endif ?>
<main class="onboarding etape-onboarding<?= $etape >= $total ? ' etape-onboarding--derniere' : '' ?>">
    <p class="onboarding__progression progression progression--onboarding"><?= (int) $etape ?> / <?= (int) $total ?></p>
    <?php // Annonce du duo : la combinaison validée la dessine en titre seul (trames, etape-onboarding), à reprendre en S6. ?>
    <h1 class="etape-onboarding__annonce-duo">Votre journée à deux.</h1>
    <?php // Le fil relie les règles : la courante en grand et encadrée, les autres en retrait, avant et après elle. ?>
    <ol class="etape-onboarding__fil">
        <?php foreach ($titres as $rang => $titreRegle): ?>
            <?php if ($rang + 1 === (int) $etape): ?>
                <li class="regle regle--fil" aria-current="step">
                    <img class="illustration regle__illustration" src="medias/illustration-regle.svg" alt="">
                    <h2 class="onboarding__titre regle__titre texte-ajuste" style="--longueur: <?= longueurMot($regle['titre']) ?>"><?= e($regle['titre']) ?></h2>
                    <p class="onboarding__texte regle__texte"><?= e($regle['texte']) ?></p>
                </li>
            <?php else: ?>
                <li class="etape-onboarding__<?= $rang + 1 < $etape ? 'regle-passee' : 'regle-a-venir' ?>"><?= e($titreRegle) ?></li>
            <?php endif ?>
        <?php endforeach ?>
    </ol>
    <?php if ($etape < $total): ?>
        <a class="bouton etape-onboarding__action" href="index.php?ecran=onboarding&amp;etape=<?= (int) $etape + 1 ?>">Suivant</a>
    <?php else: ?>
        <form class="etape-onboarding__action" method="post" action="index.php?ecran=onboarding">
            <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
            <button class="bouton" type="submit">C'est parti</button>
        </form>
    <?php endif ?>
    <a class="etape-onboarding__regles-completes" href="index.php?ecran=regles&amp;origine=<?= ReglesControleur::parametre(OrigineRegles::Onboarding) ?>&amp;etape=<?= (int) $etape ?>">Règles complètes</a>
    <?php // « Passer » a le même effet que le bouton du dernier écran. ?>
    <form class="etape-onboarding__passer" method="post" action="index.php?ecran=onboarding">
        <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
        <button class="lien" type="submit">Passer</button>
    </form>
</main>
