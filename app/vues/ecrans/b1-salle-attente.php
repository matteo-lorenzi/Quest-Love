<?php
// Vue de la salle d'attente — B1 — lot 1 — A.
// Reçoit de SalleAttenteControleur : $dejaEnDuo ; pour la variante, $pseudo (celui du joueur) et $partenaire (pseudo ou null) ;
// sinon $code (« XXXX-XXXX »), $echeance, $saisie (à reprendre), $refus (RefusCode ou null) et $attente (heure de réessai ou null).
// Les textes sont à relire en S6 avec les autres textes d'interface.

// Heure au format français, sans les secondes : « 14 h 32 », lu correctement par les lecteurs d'écran.
$heure = fn (DateTimeImmutable $date) => $date->format('G \h i');
$messageErreur = null;
if (!$dejaEnDuo) {
    $messageErreur = match (true) {
        $attente !== null => 'Trop d\'essais de code. Par sécurité, tu pourras réessayer à ' . $heure($attente) . '.',
        $refus === RefusCode::Format => 'Ce texte n\'est pas un code : un code compte 8 caractères, lettres et chiffres.',
        $refus === RefusCode::PropreCode => 'C\'est ton propre code. Donne-le à ton partenaire, et saisis ici le sien.',
        $refus === RefusCode::Expire => 'Ce code a expiré. Demande un nouveau code à ton partenaire.',
        $refus === RefusCode::PasValable => 'Ce code n\'est pas valable. Vérifie-le avec ton partenaire : il a peut-être demandé un nouveau code.',
        default => null,
    };
}
?>
<header class="entete-ecran">
    <a class="entete-ecran__retour" href="index.php?ecran=profil" aria-label="Profil">←</a>
    <h1 class="entete-ecran__titre">Salle d'attente</h1>
</header>
<main class="salle-attente">
    <?php if ($dejaEnDuo): ?>
        <section class="message-attente message-attente--deja-en-duo" aria-label="Ton duo">
            <?php
            $pseudoDuo = $pseudo;
            $partenaireDuo = $partenaire;
            require __DIR__ . '/../composants/carte-duo.php';
            ?>
            <p class="message-attente__message">Pour rejoindre un autre duo, quitte d'abord ton duo actuel.</p>
            <div class="message-attente__actions">
                <a class="bouton" href="index.php?ecran=accueil">Retour à l'accueil</a>
                <p><a href="index.php?ecran=quitter-duo&amp;origine=<?= QuitterDuoControleur::parametre(OrigineQuitterDuo::SalleAttente) ?>">Quitter mon duo</a></p>
            </div>
        </section>
    <?php else: ?>
        <?php if ($messageErreur !== null): ?>
            <!-- En tête de page, pour être lue en premier après l'annonce du titre « Erreur : ». -->
            <p class="salle-attente__erreur formulaire__erreur-generale zone-erreur zone-erreur--generale" id="erreur-code"><?= e($messageErreur) ?></p>
        <?php endif ?>

        <section class="code-invitation" aria-labelledby="titre-code">
            <h2 class="code-invitation__titre" id="titre-code">Ton code</h2>
            <p class="code-invitation__consigne">Donne ce code à ton partenaire : il le saisit de son côté, et votre duo se forme.</p>
            <?php
            // Tuiles cachées au lecteur d'écran, qui épellerait le code : il lit une fois le code entier, en texte masqué, que la copie prend aussi.
            // Deux lignes de tuiles, « XXXX- » puis « XXXX », en texte ajusté sur la moitié la plus longue (§ 4.5) : les deux gardent la même taille.
            $moities = str_split($code, 5);
            $longueurMoitie = max(array_map('longueurVisible', $moities));
            ?>
            <p class="salle-attente__code code-invitation__code">
                <span class="texte-masque"><?= e($code) ?></span>
                <span class="code-invitation__tuiles" aria-hidden="true"><?php foreach ($moities as $moitie): ?>
                    <span class="code-invitation__ligne texte-ajuste" style="--longueur: <?= $longueurMoitie ?>"><?php foreach (str_split($moitie) as $caractere): ?><span class="code-invitation__<?= $caractere === '-' ? 'separateur' : 'tuile' ?>"><?= e($caractere) ?></span><?php endforeach ?></span>
                <?php endforeach ?></span>
            </p>
            <p class="echeance code-invitation__echeance">Valable une seule fois, jusqu'à <?= e($heure($echeance)) ?>.</p>
            <form class="code-invitation__nouveau-code" method="post" action="index.php?ecran=salle-attente">
                <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                <input type="hidden" name="action" value="nouveau-code">
                <button class="lien" type="submit">Nouveau code</button>
            </form>
        </section>

        <div class="message-attente">
            <img class="illustration message-attente__illustration" src="medias/illustration-attente.svg" alt="">
            <p class="message-attente__message">[TEXTE À RÉDIGER : ton partenaire, bientôt]</p>
        </div>

        <section aria-labelledby="titre-saisie">
            <h2 id="titre-saisie">Le code de ton partenaire</h2>
            <form class="formulaire" method="post" action="index.php?ecran=salle-attente">
                <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                <div class="formulaire__champ champ">
                    <label for="code">Code reçu</label>
                    <!-- Pas de maxlength ni de motif : le copier-coller de « XXXX-XXXX », avec ou sans tiret, doit passer (cadrage § 6.6). -->
                    <input
                        id="code" name="code" type="text" required autocomplete="off" autocapitalize="characters" spellcheck="false"
                        value="<?= e($saisie) ?>"
                        <?php if ($messageErreur !== null): ?>aria-invalid="true" aria-describedby="erreur-code"<?php endif ?>
                    >
                </div>
                <button class="bouton formulaire__action" type="submit">Rejoindre mon partenaire</button>
            </form>
        </section>
    <?php endif ?>
</main>
