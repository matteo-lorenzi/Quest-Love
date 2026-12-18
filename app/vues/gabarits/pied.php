<?php // Gabarit de pied — tous écrans — lot 1 — commun. Reçoit $heureSimulee (texte de jourEtHeure, null hors démonstration) et $horlogeReglable de Vue::rendre. ?>
<?php if ($heureSimulee !== null): ?>
    <footer class="pied">
        <!-- Visible pour qu'une démonstration ne soit jamais confondue avec l'heure réelle (doc technique § 3.8). -->
        <?php $mention = '[TEXTE À RÉDIGER : horloge de démonstration active] (' . $heureSimulee . ')' ?>
        <?php if ($horlogeReglable): ?>
            <?php // Seul lien vers G2 de toute l'application : aucun menu ne la montre (spec #165). ?>
            <p class="pied__horloge"><a class="lien" href="index.php?ecran=horloge"><?= e($mention) ?></a></p>
        <?php else: ?>
            <p class="pied__horloge"><?= e($mention) ?></p>
        <?php endif ?>
    </footer>
<?php endif ?>
</body>
</html>
