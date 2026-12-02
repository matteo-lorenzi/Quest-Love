<?php
// Composant carte du duo — F1 (B1 et B2 à venir) — refonte graphique (lot 1) — commun : les initiales du duo face à face, puis la phrase qui nomme le partenaire.
// Reçoit : $pseudo (joueur connecté) et $partenaire (pseudo du partenaire). Le pseudo, coupé par « … » à l'affichage seulement, reste entier pour le lecteur d'écran.
?>
<div class="carte-duo">
    <?php
    $pseudoInitiales = $pseudo;
    $classesInitiales = 'initiales--joueur carte-duo__initiales';
    require __DIR__ . '/initiales.php';
    $pseudoInitiales = $partenaire;
    $classesInitiales = 'initiales--partenaire carte-duo__initiales';
    require __DIR__ . '/initiales.php';
    ?>
    <p class="carte-duo__texte texte-coupe">Tu es en duo avec <?= e($partenaire) ?></p>
</div>
