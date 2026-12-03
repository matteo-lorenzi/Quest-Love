<?php
// Gabarit de la barre basse — C1, F1 et écrans principaux — lot 1 — commun. Onglets Accueil, Gages, Historique et Profil en pictogrammes (doc technique § 4.1, cadrage § 8.5).
// L'onglet actif est celui de la vue rendue ($vue, posée par Vue::rendre). Chaque picto est caché au lecteur d'écran : le libellé en texte masqué nomme l'onglet.
// Tracés exportés du composant Figma navigation/onglet (247:559, page Design system), couleurs retirées : composants.css les pose en currentColor.
// TODO(simplif): Gages et Historique restent des onglets indisponibles, sans lien (« Gages, bientôt »), jusqu'à leurs écrans au lot 2.
$onglets = [
    'accueil' => ['Accueil', 'c1-accueil', '<path d="M4 11L12 4L20 11V20H14V14H10V20H4V11Z"/>'],
    'gages' => ['Gages', null, '<path d="M12 20C12 20 3.5 14.5 3.5 9C3.5 6.2 5.5 4.5 7.8 4.5C9.6 4.5 11.1 5.6 12 7C12.9 5.6 14.4 4.5 16.2 4.5C18.5 4.5 20.5 6.2 20.5 9C20.5 14.5 12 20 12 20Z"/>'],
    'historique' => ['Historique', null, '<path d="M20.5 12C20.5 16.6944 16.6944 20.5 12 20.5C7.30558 20.5 3.5 16.6944 3.5 12C3.5 7.30558 7.30558 3.5 12 3.5C16.6944 3.5 20.5 7.30558 20.5 12Z"/><path d="M12 7.5V12L15 14"/>'],
    'profil' => ['Profil', 'f1-profil', '<path d="M15.5 8.5C15.5 10.433 13.933 12 12 12C10.067 12 8.5 10.433 8.5 8.5C8.5 6.567 10.067 5 12 5C13.933 5 15.5 6.567 15.5 8.5Z"/><path d="M5 20C5 16.5 8 14 12 14C16 14 19 16.5 19 20H5Z"/>'],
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
