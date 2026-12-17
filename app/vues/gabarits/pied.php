<?php // Gabarit de pied — tous écrans — lot 1 — commun. Reçoit $heureSimulee de Vue::rendre (null hors démonstration). ?>
<?php if ($heureSimulee !== null): ?>
    <footer class="pied">
        <!-- Visible pour qu'une démonstration ne soit jamais confondue avec l'heure réelle (doc technique § 3.8). -->
        <p class="pied__horloge">[TEXTE À RÉDIGER : horloge de démonstration active] (<?= e($heureSimulee->format('d/m/Y H:i')) ?>)</p>
    </footer>
<?php endif ?>
</body>
</html>
