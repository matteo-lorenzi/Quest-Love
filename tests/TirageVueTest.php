<?php
// Tests des vues c2-tirage et c3-defi-recu (éventail, cadran, carte piochée, illustration) — C2 Tirage et C3 Défi reçu — parcours 2 (journée de jeu) — refonte graphique (lot 1) — B.

use PHPUnit\Framework\TestCase;

// Vue.php définit e() ; les entités viennent du chargement automatique de l'amorce.
require_once __DIR__ . '/../app/noyau/Vue.php';

class TirageVueTest extends TestCase
{
    private function defis(): array
    {
        return [
            new Defi(1, 'Trois compliments', 'Fais trois compliments sincères à ton partenaire.', 1, 'Complicité'),
            new Defi(2, 'Petit-déjeuner', 'Prépare le petit-déjeuner de ton partenaire.', 2, 'Attention'),
            new Defi(3, 'Chanson', 'Chante une chanson à ton partenaire.', 3, 'Audace'),
        ];
    }

    // Rend C2 comme Vue::rendre le ferait, sans gabarit d'en-tête ni de pied.
    private function rendreTirage(?int $retournee = null, int $secondesAvantMidi = 9600, int $resteMatinee = 22, bool $midiPasse = false): string
    {
        $vue = 'c2-tirage';
        $defis = $midiPasse ? [] : $this->defis();
        $message = $midiPasse ? 'Il est midi passé.' : null;
        $jeton = 'jeton-de-test';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/c2-tirage.php';
        return ob_get_clean();
    }

    // Cadran statique : la part restante de la matinée est écrite par le serveur dans le dessin, caché, et la légende la dit en texte ; aucun décompte sur C2 (doc technique § 4.3).
    public function testLeCadranPorteLaValeurDuServeurEtSaLegendeEnTexte(): void
    {
        $html = $this->rendreTirage(secondesAvantMidi: 9600, resteMatinee: 22);

        $this->assertStringContainsString('class="echeance echeance--cadran eventail__echeance"', $html);
        $this->assertStringContainsString('<svg class="echeance__cadran" aria-hidden="true"', $html);
        $this->assertStringContainsString('stroke-dasharray="22 100"', $html);
        $this->assertMatchesRegularExpression('#<span class="echeance__legende">[^<]*2 h 40</span>#', $html);
        $this->assertStringNotContainsString('echeance.js', $html);
    }

    // Avant la pioche : titre de l'écran en Anton (tirage__titre), trois cartes face cachée, trois liens nommés en texte, sans emplacement ni illustration.
    public function testLEventailMontreTroisCartesCacheesEnLiens(): void
    {
        $html = $this->rendreTirage();

        $this->assertStringContainsString('<h1 class="entete-ecran__titre tirage__titre">', $html);
        $this->assertStringContainsString('<div class="eventail">', $html);
        $this->assertSame(3, substr_count($html, 'class="carte-defi carte-defi--cachee"'));
        $this->assertStringContainsString('href="index.php?ecran=tirage&amp;carte=3"><span class="texte-masque">Carte 3</span></a>', $html);
        $this->assertStringNotContainsString('eventail__emplacement', $html);
        $this->assertStringNotContainsString('illustration', $html);
    }

    // Carte piochée : elle monte dans l'emplacement avec son illustration décorative et l'action, sa place reste vide, les deux autres restent à toucher.
    public function testLaCartePiocheeLaisseSaPlaceVide(): void
    {
        $html = $this->rendreTirage(retournee: 2);

        $this->assertStringContainsString('<div class="eventail eventail--pioche">', $html);
        $this->assertStringContainsString('<div class="eventail__emplacement">', $html);
        $this->assertStringContainsString('Petit-déjeuner', $html);
        $this->assertStringContainsString('<img class="illustration carte-defi__illustration" src="medias/illustration-defi.svg" alt=""', $html);
        $this->assertStringContainsString('<input type="hidden" name="carte" value="2">', $html);
        $this->assertStringContainsString('<li class="eventail__place eventail__place--vide"><span class="texte-masque">Carte 2, piochée</span></li>', $html);
        $this->assertSame(2, substr_count($html, 'class="carte-defi carte-defi--cachee"'));
        $this->assertStringNotContainsString('carte=2"', $html);
    }

    // Spec #160 : le titre de la carte se règle sur son mot le plus long, qui doit tenir sur une ligne sans être cassé ; la ligne peut se couper au trait d'union
    // (« déjeuner », 8 lettres, et non « Petit-déjeuner », 14). Le titre reste entier et échappé dans la page.
    public function testLeTitreDeLaCarteSeRegleSurSonMotLePlusLong(): void
    {
        $html = $this->rendreTirage(retournee: 2);

        $this->assertStringContainsString('<h2 class="carte-defi__titre texte-ajuste" style="--longueur: 8">Petit-déjeuner</h2>', $html);
    }

    // Passé 12 h : seul le message, en zone d'erreur, sans éventail ni cadran.
    public function testPasseMidiSeulLeMessageEstMontre(): void
    {
        $html = $this->rendreTirage(midiPasse: true);

        $this->assertStringContainsString('<p class="tirage__message zone-erreur" role="alert">Il est midi passé.</p>', $html);
        $this->assertStringNotContainsString('class="eventail', $html);
        $this->assertStringNotContainsString('echeance', $html);
    }

    // C3 en cours : la carte reçue porte son illustration décorative, l'échéance reste du texte du serveur que echeance.js décompte.
    public function testLeDefiRecuPorteSonIllustrationEtSonEcheanceEnTexte(): void
    {
        $vue = 'c3-defi-recu';
        $defi = $this->defis()[0];
        $missionId = 7;
        $enCours = true;
        $confirmerRealise = false;
        $dateLimite = new DateTimeImmutable('2026-12-03 00:00:00', new DateTimeZone('Europe/Paris'));
        $secondesRestantes = 3 * 3600 + 5 * 60;
        $jeton = 'jeton-de-test';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/c3-defi-recu.php';
        $html = ob_get_clean();

        $this->assertStringContainsString('<img class="illustration carte-defi__illustration" src="medias/illustration-defi.svg" alt=""', $html);
        $this->assertStringContainsString('<p class="echeance">', $html);
        $this->assertStringContainsString('data-secondes="11100"', $html);
        $this->assertStringContainsString('>3 h 05 min</span>', $html);
        $this->assertStringContainsString('<script src="scripts/echeance.js" defer></script>', $html);
    }
}
