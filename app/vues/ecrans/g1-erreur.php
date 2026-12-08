<?php
// Vue d'erreur — G1 — tous parcours (sortie d'erreur) — lot 1 — B. Reçoit $titre et $texte (selon le code HTTP) d'ErreurControleur.
// Un seul lien de sortie, vers l'entrée de l'application : bienvenue renvoie un joueur connecté vers son étape (spec #122). Section bloc-evenement --erreur des trames, en mélange BEM.
?>
<main class="erreur bloc-evenement bloc-evenement--erreur">
    <img class="illustration bloc-evenement__illustration" src="medias/illustration-erreur.svg" alt="">
    <h1 class="erreur__titre bloc-evenement__titre"><span class="texte-ajuste" style="--longueur: <?= longueurMot($titre) ?>"><?= e($titre) ?></span></h1>
    <p class="erreur__texte bloc-evenement__texte"><?= e($texte) ?></p>
    <a class="erreur__lien bouton bloc-evenement__action" href="index.php">[TEXTE À RÉDIGER : retour à l'accueil]</a>
</main>
