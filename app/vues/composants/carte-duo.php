<?php
// Composant carte du duo — B1 (déjà en duo), B2 (attente), F1 — lot 1 — commun : rappelle avec qui le joueur forme son duo.
// Reçoit : $pseudoDuo (pseudo du joueur) et $partenaireDuo (pseudo du partenaire, ou null s'il n'a pas pu être lu).
// Phrase en texte-ajuste : la vue écrit sa longueur visible (doc technique § 4.5) ; elle passe à la ligne, « … » en dernier recours, et reste entière dans la page (cadrage § 9).
$texteDuo = $partenaireDuo !== null ? 'Tu es en duo avec ' . $partenaireDuo : 'Tu joues déjà en duo.';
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
    <p class="carte-duo__texte texte-ajuste" style="--longueur: <?= longueurVisible($texteDuo) ?>"><?= e($texteDuo) ?></p>
</div>
