<?php
// Composant carte de défi — C1, C2 et C3 — lot 1 — commun : catégorie, titre, description (doc technique § 4.2) ; le statut arrivera avec C3.
// Reçoit : $defi (Defi) et, au besoin, $classesCarte (modificateur et classe de la section qui la porte : « carte-defi--resume zone-action__carte » en C1)
// et $illustrationCarte (vrai en C2 carte piochée et en C3 : brique illustration, décorative, texte de remplacement vide, cadrage § 9).
?>
<article class="carte-defi<?= isset($classesCarte) ? ' ' . $classesCarte : '' ?>">
    <p class="carte-defi__categorie"><?= e($defi->libelleCategorie) ?></p>
    <h2 class="carte-defi__titre texte-ajuste" style="--longueur: <?= longueurMot($defi->titre) ?>"><?= e($defi->titre) ?></h2>
    <p class="carte-defi__description"><?= e($defi->description) ?></p>
    <?php if (!empty($illustrationCarte)): ?>
        <img class="illustration carte-defi__illustration" src="medias/illustration-defi.svg" alt="" width="56" height="56">
    <?php endif ?>
</article>
