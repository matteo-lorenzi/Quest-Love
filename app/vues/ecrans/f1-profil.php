<?php
// Vue du profil — F1 — parcours Profil, duo et système — lot 1 — A.
// Reçoit de ProfilControleur : $pseudo et $identifiant (du joueur connecté), $carteDuo (ligne du duo et « Quitter mon duo »),
// $partenaire (pseudo seul, cadrage § 10), $barre (barre basse) et $retour (écran de la flèche ←, ou null).
// Textes d'attente, à relire en S6 (cadrage § 8.3). Sections des trames : identite, carte-duo (composant), liste-liens (numéros en compteur CSS), zone-sensible. Pseudo et identifiant en texte-ajuste : la vue écrit leur longueur visible, la feuille en tire la taille (doc technique § 4.5) ; le texte reste entier dans la page.
?>
<header class="entete-ecran<?= $retour === null ? ' entete-ecran--sans-retour' : '' ?>">
    <?php if ($retour !== null): ?>
        <a class="entete-ecran__retour" href="index.php?ecran=<?= e($retour) ?>" aria-label="Retour">←</a>
    <?php endif ?>
    <h1 class="entete-ecran__titre">Mon profil</h1>
</header>
<main class="profil">
    <div class="identite">
        <p class="identite__pseudo texte-ajuste" style="--longueur: <?= longueurVisible($pseudo) ?>"><?= e($pseudo) ?></p>
        <p>
            <span class="identite__libelle profil__libelle">Ton identifiant · celui qui t'ouvre la porte</span><br>
            <span class="identite__identifiant texte-ajuste" style="--longueur: <?= longueurVisible($identifiant) ?>"><?= e($identifiant) ?></span>
        </p>
    </div>
    <?php if ($carteDuo) {
        $pseudoDuo = $pseudo;
        $partenaireDuo = $partenaire;
        require __DIR__ . '/../composants/carte-duo.php';
    } ?>

    <ul class="liste-liens">
        <li><a class="liste-liens__lien" href="index.php?ecran=regles&amp;origine=<?= ReglesControleur::parametre(OrigineRegles::Profil) ?>">Règles du jeu <span class="liste-liens__precision">· un petit rappel des règles ?</span></a></li>
        <li><a class="liste-liens__lien" href="index.php?ecran=legal">Pages légales <span class="liste-liens__precision">· les petits caractères</span></a></li>
        <li>
            <form method="post" action="index.php?ecran=deconnexion">
                <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                <button class="liste-liens__lien" type="submit">Se déconnecter <span class="liste-liens__precision">· à demain ?</span></button>
            </form>
        </li>
    </ul>

    <section class="zone-sensible" aria-labelledby="titre-sensible">
        <h2 id="titre-sensible" class="zone-sensible__titre">Ici, on réfléchit avant de cliquer</h2>
        <?php if ($carteDuo): ?>
            <a class="zone-sensible__lien bouton bouton--secondaire" href="index.php?ecran=quitter-duo&amp;origine=<?= QuitterDuoControleur::parametre(OrigineQuitterDuo::Profil) ?>">Quitter mon duo</a>
        <?php endif ?>
        <a class="zone-sensible__lien zone-sensible__lien--discret lien" href="index.php?ecran=supprimer-compte">Supprimer mon compte</a>
    </section>
</main>
<?php if ($barre) {
    require __DIR__ . '/../gabarits/navigation.php';
} ?>
