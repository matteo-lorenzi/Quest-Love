<?php
// Composant bloc d'événement — D1, D3, D5 — lot 1 — B : titre, texte, action unique (doc technique § 4.2). Gabarit « écran d'événement » en fond accent (spec #139).
// Reçoit : $variante (expire, zero ou dissous : modificateur des trames), $etiquette (D1 : date du serveur, sinon null), $titre, $texte, $pv (jauge de D1 et D5, null en D3), $ecranAction (écran de l'action), $libelleAction.
// L'action est un lien : rien n'est écrit, le routeur ramène à l'événement suivant s'il y en a un. Fil coupé et « −1 » de D1 : décor de composants.css, sans contenu ici ; illustration en D3 et D5 seulement (vitrine 239:655).
?>
<main class="bloc-evenement bloc-evenement--<?= $variante ?>">
    <?php if ($etiquette !== null): ?>
        <p class="bloc-evenement__etiquette"><?= e($etiquette) ?></p>
    <?php endif ?>
    <?php if ($variante !== 'expire'): ?>
        <img class="illustration bloc-evenement__illustration" src="medias/illustration-evenement.svg" alt="">
    <?php endif ?>
    <h1 class="bloc-evenement__titre"><?= e($titre) ?></h1>
    <p class="bloc-evenement__texte"><?= e($texte) ?></p>
    <?php if ($pv !== null) {
        $pvJauge = $pv;
        $classesJauge = 'jauge-pv--evenement bloc-evenement__rappel';
        require __DIR__ . '/jauge-pv.php';
    } ?>
    <a class="bouton bloc-evenement__action" href="index.php?ecran=<?= e($ecranAction) ?>"><?= e($libelleAction) ?></a>
</main>
