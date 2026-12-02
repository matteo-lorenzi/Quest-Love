<?php
// Composant jauge de points de vie — C1, D1, D5 — lot 1 — commun : un cœur par point de départ, le perdu dessiné en creux, puis le chiffre (cadrage § 8.5).
// Reçoit : $pvJauge (points de vie montrés), $classesJauge (modificateur de variante, --colonne ou --evenement, et classe de la section qui la porte).
// Tracé du cœur exporté du composant Figma jauge-pv/coeur (247:288, page Design system), couleurs posées par composants.css.
// Cœurs cachés au lecteur d'écran : le chiffre en texte porte l'information, sans dépendre de la forme ni de la couleur (cadrage § 9).
?>
<p class="jauge-pv <?= $classesJauge ?>">
    <?php for ($coeur = 1; $coeur <= Joueur::PV_DEPART; $coeur++): ?>
        <svg class="jauge-pv__coeur<?= $coeur > $pvJauge ? ' jauge-pv__coeur--perdu' : '' ?>" aria-hidden="true" focusable="false" viewBox="0 0 18 16"><path d="M9 15C9 15 1 10 1 5.2C1 2.8 2.9 1 5 1C6.7 1 8.2 2 9 3.4C9.8 2 11.3 1 13 1C15.1 1 17 2.8 17 5.2C17 10 9 15 9 15Z"/></svg>
    <?php endfor ?>
    <span class="jauge-pv__chiffre"><?= $pvJauge ?> PV</span>
</p>
