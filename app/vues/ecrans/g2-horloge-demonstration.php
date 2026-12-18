<?php
// Vue de l'horloge de démonstration — G2 — parcours de démonstration (soutenance) — Retouches — commun.
// Reçoit de HorlogeDemonstrationControleur : $heure (heure simulée en texte), $reglee et $refus (résultat du dernier réglage), $moments (valeur envoyée => libellé du bouton).
// Aucune barre de navigation : écran de démonstration, atteint seulement par la mention du pied de page. Aucune heure saisie, seulement trois boutons.
// Titre en texte-ajuste, réglé sur son mot le plus long (doc technique § 4.5) : « démonstration » débordait de l'écran à 200 %.
?>
<header class="entete-ecran entete-ecran--sans-retour">
    <h1 class="entete-ecran__titre texte-ajuste" style="--longueur: <?= longueurMot('Horloge de démonstration') ?>">Horloge de démonstration</h1>
</header>
<main class="horloge-demonstration bloc-evenement">
    <?php if ($reglee): ?>
        <p class="bloc-evenement__texte" role="status">[TEXTE À RÉDIGER : il est maintenant] <?= e($heure) ?></p>
    <?php else: ?>
        <p class="bloc-evenement__texte">[TEXTE À RÉDIGER : heure du jeu] <?= e($heure) ?></p>
    <?php endif ?>
    <?php if ($refus): ?>
        <p class="bloc-evenement__avertissement" role="alert">[TEXTE À RÉDIGER : moment inconnu, choisir l'un des trois boutons]</p>
    <?php endif ?>
    <p class="bloc-evenement__texte">[TEXTE À RÉDIGER : chaque bouton avance l'heure du jeu jusqu'au prochain moment choisi, jamais en arrière]</p>
    <form class="horloge-demonstration__moments" method="post" action="index.php?ecran=horloge">
        <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
        <?php foreach ($moments as $valeur => $libelle): ?>
            <button class="bouton bloc-evenement__action" type="submit" name="moment" value="<?= e($valeur) ?>"><?= e($libelle) ?></button>
        <?php endforeach ?>
    </form>
</main>
