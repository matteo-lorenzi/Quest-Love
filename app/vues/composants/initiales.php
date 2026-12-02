<?php
// Composant initiales — C1 (B2 et F1 à venir) — refonte graphique (lot 1) — commun : l'initiale d'un pseudo dans une bulle ronde, en attendant les avatars dessinés du lot 3 (cadrage § 8.5).
// Reçoit : $pseudoInitiales, $classesInitiales (initiales--joueur ou initiales--partenaire, et classe de la section qui la porte).
// Cachée au lecteur d'écran : le pseudo est écrit en texte juste à côté, il ne serait pas lu deux fois.
?>
<span class="initiales <?= $classesInitiales ?>" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($pseudoInitiales, 0, 1))) ?></span>
