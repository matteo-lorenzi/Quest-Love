<?php
// Composant jauge de points de vie — C1, D1, D5 (B2 à venir) — refonte graphique (lot 1) — commun : un cœur par point de départ, le perdu dessiné en creux, puis le chiffre (cadrage § 8.5).
// Reçoit : $pvJauge (points de vie montrés), $classesJauge (modificateur de variante, --colonne ou --evenement, et classe de la section qui la porte).
// Cœurs cachés au lecteur d'écran : le chiffre en texte porte l'information, sans dépendre de la forme ni de la couleur (cadrage § 9).
?>
<p class="jauge-pv <?= $classesJauge ?>">
    <?php for ($coeur = 1; $coeur <= Joueur::PV_DEPART; $coeur++): ?>
        <svg class="jauge-pv__coeur<?= $coeur > $pvJauge ? ' jauge-pv__coeur--perdu' : '' ?>" aria-hidden="true" focusable="false" viewBox="0 0 24 24"><path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 8 3.3 4.5 6.7 4.5c2 0 3.6 1.1 5.3 3.2 1.7-2.1 3.3-3.2 5.3-3.2 3.4 0 5.3 3.5 4 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg>
    <?php endfor ?>
    <span class="jauge-pv__chiffre"><?= $pvJauge ?> PV</span>
</p>
