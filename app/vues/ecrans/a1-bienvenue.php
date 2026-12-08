<?php
// Vue de l'écran d'entrée — A1 — parcours 1 (appairage) — lot 1 — A.
// Reçoit de BienvenueControleur : $codeRecu (code d'invitation gardé en session, ou null). Il ne sert qu'à choisir la variante : il n'est jamais affiché.

// Variante « entrée par invitation » : l'étiquette, le titre et l'accroche changent, et rien ne nomme l'invitant (cadrage § 6.3).
$invite = $codeRecu !== null;
// Accroche en texte ajusté (doc technique § 4.5) : sa taille se règle sur son mot le plus long.
$accroche = $invite ? "Quelqu'un t'invite à jouer" : 'Quest & Love';
?>
<main class="bienvenue presentation<?= $invite ? ' presentation--invitation' : '' ?>">
    <img class="illustration presentation__illustration" src="medias/illustration-ambiance.svg" alt="">
    <?php if ($invite): ?>
        <p class="presentation__etiquette">invitation reçue</p>
    <?php endif ?>
    <h1 class="bienvenue__titre presentation__accroche texte-ajuste" style="--longueur: <?= longueurMot($accroche) ?>"><?= e($accroche) ?></h1>
    <?php if ($invite): ?>
        <p class="bienvenue__accroche presentation__promesse">Quest &amp; Love est un jeu à deux : chaque jour, tu choisis un défi pour ton partenaire, et lui un pour toi. Crée ton compte ou connecte-toi, ton code d'invitation t'attend en salle d'attente.</p>
    <?php else: ?>
        <p class="bienvenue__accroche presentation__promesse">Chaque jour, tu choisis un défi pour ton partenaire, et lui un pour toi. Relève le tien avant minuit, sinon tu perds un point de vie.</p>
    <?php endif ?>

    <nav class="bienvenue__actions presentation__actions" aria-label="Commencer">
        <a class="bouton" href="index.php?ecran=inscription">Créer un compte</a>
        <a class="bouton bouton--secondaire" href="index.php?ecran=connexion">J'ai déjà un compte</a>
    </nav>
</main>
<footer class="bienvenue__pied presentation__liens-legaux">
    <a href="index.php?ecran=legal">Mentions légales et confidentialité</a>
</footer>
