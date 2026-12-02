<?php
// Composant carte du duo — B1 (déjà en duo), B2 (attente), F1 à venir — refonte graphique (lot 1) — commun : rappelle avec qui le joueur forme son duo.
// Reçoit : $pseudoDuo (pseudo du joueur) et $partenaireDuo (pseudo du partenaire, ou null s'il n'a pas pu être lu).
// Le pseudo reste écrit en entier dans la page : texte-coupe ajoute « … » à l'affichage s'il déborde (cadrage § 9).
?>
<div class="carte-duo">
    <?php
    $pseudoInitiales = $pseudoDuo;
    $classesInitiales = 'initiales--joueur carte-duo__initiales';
    require __DIR__ . '/initiales.php';
    if ($partenaireDuo !== null) {
        $pseudoInitiales = $partenaireDuo;
        $classesInitiales = 'initiales--partenaire carte-duo__initiales';
        require __DIR__ . '/initiales.php';
    }
    ?>
    <p class="carte-duo__texte texte-coupe"><?= $partenaireDuo !== null ? 'Tu es en duo avec ' . e($partenaireDuo) : 'Tu joues déjà en duo.' ?></p>
</div>
