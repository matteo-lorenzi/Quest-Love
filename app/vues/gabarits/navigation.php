<?php
// Gabarit de la barre basse — C1, F1 et écrans principaux — lot 1 — commun. Onglets Accueil, Gages, Historique et Profil en pictogrammes (doc technique § 4.1, cadrage § 8.5).
// L'onglet actif est celui de la vue rendue ($vue, posée par Vue::rendre). Chaque picto est caché au lecteur d'écran : le libellé en texte masqué nomme l'onglet.
// TODO(simplif): Gages et Historique restent des onglets indisponibles, sans lien (« Gages, bientôt »), jusqu'à leurs écrans au lot 2.
$onglets = [
    'accueil' => ['Accueil', 'c1-accueil', '<path d="M4 11 12 4l8 7v9h-5v-6H9v6H4z"/>'],
    'gages' => ['Gages', null, '<path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 8 3.3 4.5 6.7 4.5c2 0 3.6 1.1 5.3 3.2 1.7-2.1 3.3-3.2 5.3-3.2 3.4 0 5.3 3.5 4 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/>'],
    'historique' => ['Historique', null, '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>'],
    'profil' => ['Profil', 'f1-profil', '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6z"/>'],
];
?>
<nav class="navigation" aria-label="Navigation principale">
    <?php foreach ($onglets as $ecran => [$libelle, $vueOnglet, $dessin]): ?>
        <?php $picto = '<svg class="navigation__picto" aria-hidden="true" focusable="false" viewBox="0 0 24 24">' . $dessin . '</svg>' ?>
        <?php if ($vueOnglet === null): ?>
            <span class="navigation__onglet navigation__onglet--indisponible"><?= $picto ?><span class="texte-masque"><?= $libelle ?>, bientôt</span></span>
        <?php elseif ($vue === $vueOnglet): ?>
            <a class="navigation__onglet navigation__onglet--actif" href="index.php?ecran=<?= $ecran ?>" aria-current="page"><?= $picto ?><span class="texte-masque"><?= $libelle ?></span></a>
        <?php else: ?>
            <a class="navigation__onglet" href="index.php?ecran=<?= $ecran ?>"><?= $picto ?><span class="texte-masque"><?= $libelle ?></span></a>
        <?php endif ?>
    <?php endforeach ?>
</nav>
