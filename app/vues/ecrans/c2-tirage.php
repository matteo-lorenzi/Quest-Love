<?php
// Vue du tirage — C2 — parcours 2 (journée de jeu) — lot 1 — B. Étape « éventail » : trois cartes face cachée ; étape « carte piochée » : la carte touchée se retourne et porte la confirmation du choix.
// Reçoit de TirageControleur : $defis (les trois Defi, dans l'ordre du tirage), $retournee (numéro 1 à 3 de la carte retournée, ou null), $message (journée passée, ou null),
// $secondesAvantMidi et $resteMatinee (part restante de la matinée, 0 à 100, dessinée par le cadran), et $jeton. Passé 12 h, $defis est vide : seul le message est montré.
// Sans JavaScript, chaque carte cachée est un lien et la confirmation un formulaire POST : atteignables au toucher et au clavier, dans l'ordre du document (cadrage § 9).
// La carte piochée monte dans l'emplacement au-dessus de la roue et laisse sa place vide. eventail.js ne fait qu'animer la sortie de la carte touchée. Textes d'attente, à relire en S6.
?>
<header class="entete-ecran">
    <h1 class="entete-ecran__titre">Pioche le défi de ton partenaire</h1>
</header>
<main class="tirage">
    <?php if ($message !== null): ?>
        <p class="tirage__message zone-erreur" role="alert"><?= e($message) ?></p>
    <?php endif ?>
    <?php if ($defis !== []): ?>
        <?php // Minute supérieure, comme sur C3 : 30 s restantes ne s'affichent pas « 0 h 00 ». ?>
        <?php $minutesAvantMidi = intdiv($secondesAvantMidi + 59, 60) ?>
        <div class="eventail<?= $retournee !== null ? ' eventail--pioche' : '' ?>">
            <?php // Cadran statique calculé par le serveur, sans décompte : echeance.js reste réservé à C3 (doc technique § 4.3). Le dessin est caché, la légende en texte porte l'information. ?>
            <p class="echeance echeance--cadran eventail__echeance">
                <svg class="echeance__cadran" aria-hidden="true" focusable="false" viewBox="0 0 36 36">
                    <circle class="echeance__disque" cx="18" cy="18" r="16.5"/>
                    <circle class="echeance__reste" cx="18" cy="18" r="8" pathLength="100" stroke-dasharray="<?= $resteMatinee ?> 100" transform="rotate(-90 18 18)"/>
                </svg>
                <span class="echeance__legende">[TEXTE À RÉDIGER : choix avant 12 h, temps restant] <?= sprintf('%d h %02d', intdiv($minutesAvantMidi, 60), $minutesAvantMidi % 60) ?></span>
            </p>
            <?php if ($retournee !== null): ?>
                <div class="eventail__emplacement">
                    <?php
                    $defi = $defis[$retournee - 1];
                    $illustrationCarte = true;
                    require __DIR__ . '/../composants/carte-defi.php';
                    ?>
                    <?php // Pas d'action « reposer » : toucher une autre carte remplace celle-ci, et seule la confirmation écrit (zonage). ?>
                    <form method="post" action="index.php?ecran=tirage">
                        <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                        <input type="hidden" name="carte" value="<?= $retournee ?>">
                        <button class="bouton eventail__action" type="submit">Attribuer</button>
                    </form>
                    <p class="eventail__rappel">[TEXTE À RÉDIGER : rappel, le choix est définitif]</p>
                </div>
            <?php endif ?>
            <ol class="eventail__places">
                <?php foreach (array_keys($defis) as $rang): ?>
                    <?php if ($rang + 1 === $retournee): ?>
                        <li class="eventail__place eventail__place--vide"><span class="texte-masque">Carte <?= $rang + 1 ?>, piochée</span></li>
                    <?php else: ?>
                        <li class="eventail__place"><a class="carte-defi carte-defi--cachee" href="index.php?ecran=tirage&amp;carte=<?= $rang + 1 ?>"><span class="texte-masque">Carte <?= $rang + 1 ?></span></a></li>
                    <?php endif ?>
                <?php endforeach ?>
            </ol>
        </div>
    <?php endif ?>
    <p><a class="lien" href="index.php?ecran=accueil">Retour à l'accueil</a></p>
</main>
<script src="scripts/eventail.js" defer></script>
