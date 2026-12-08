<?php
// Tests de la vue d-evenement et de G1 (composant bloc-evenement) — D1, D3, D5, G1 — parcours 2 (journée de jeu) et sortie d'erreur — refonte graphique (lot 1) — B.

use PHPUnit\Framework\TestCase;

// Vue.php définit e() ; Joueur vient du chargement automatique de l'amorce.
require_once __DIR__ . '/../app/noyau/Vue.php';

class EvenementVueTest extends TestCase
{
    // Rend l'écran d'événement comme Vue::rendre le ferait, sans gabarit d'en-tête ni de pied.
    // La variante vient de l'énumération, comme dans EvenementControleur ; la pénalité n'est passée qu'en D1.
    private function rendre(Evenement $evenement, ?int $pv, ?string $etiquette = null, ?int $penalite = null): string
    {
        $vue = 'd-evenement';
        $variante = $evenement->modificateur();
        $titre = 'Défi expiré';
        $texte = 'Ton défi <b>';
        $ecranAction = 'accueil';
        $libelleAction = 'Revenir';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/d-evenement.php';
        return ob_get_clean();
    }

    // D1 : la variante --expire (les deux cas de D1), le « −1 » géant tiré de la constante, l'étiquette datée du serveur, la jauge en rappel (cœurs cachés, perdus en creux, chiffre en texte) et l'action principale.
    public function testD1PorteSaVarianteSonEtiquetteEtLaJaugeEnRappel(): void
    {
        $html = $this->rendre(Evenement::DefiExpire, 4, '02/12 — 00 h 00', PointsDeVieService::PENALITE);

        $this->assertStringContainsString('<main class="bloc-evenement bloc-evenement--expire" data-penalite="−' . PointsDeVieService::PENALITE . '">', $html);
        $this->assertStringContainsString('bloc-evenement--expire', $this->rendre(Evenement::DefiExpireJamaisDecouvert, 4));
        $this->assertStringContainsString('<p class="bloc-evenement__etiquette">02/12 — 00 h 00</p>', $html);
        $this->assertStringContainsString('class="jauge-pv jauge-pv--evenement bloc-evenement__rappel"', $html);
        $this->assertSame(Joueur::PV_DEPART, preg_match_all('#<svg class="jauge-pv__coeur[^"]*" aria-hidden="true"#', $html));
        $this->assertSame(Joueur::PV_DEPART - 4, substr_count($html, 'jauge-pv__coeur--perdu'));
        $this->assertStringContainsString('<span class="jauge-pv__chiffre">4 PV</span>', $html);
        $this->assertStringContainsString('<a class="bouton bloc-evenement__action" href="index.php?ecran=accueil">Revenir</a>', $html);
        $this->assertStringContainsString('Ton défi &lt;b&gt;', $html);
        $this->assertStringNotContainsString('illustration', $html);
    }

    // Spec #160 : le titre se règle sur son mot le plus long (« expiré »), dans un span : le titre de D1 garde son fil coupé (::after), que la coupe du texte ajusté masquerait.
    public function testLeTitreSeRegleSurSonMotLePlusLong(): void
    {
        $html = $this->rendre(Evenement::DefiExpire, 4, '02/12 — 00 h 00', PointsDeVieService::PENALITE);

        $this->assertStringContainsString('<h1 class="bloc-evenement__titre"><span class="texte-ajuste" style="--longueur: 6">Défi expiré</span></h1>', $html);
    }

    // D1 suivi de D5 : la jauge montre la chute à zéro, tous les cœurs en creux.
    public function testD1AZeroMontreTousLesCoeursEnCreux(): void
    {
        $html = $this->rendre(Evenement::DefiExpire, 0, '02/12 — 00 h 00', PointsDeVieService::PENALITE);

        $this->assertSame(Joueur::PV_DEPART, substr_count($html, 'jauge-pv__coeur--perdu'));
        $this->assertStringContainsString('<span class="jauge-pv__chiffre">0 PV</span>', $html);
    }

    // D3 : variante --dissous, ni étiquette ni jauge ; le décor de D1 n'a aucun contenu dans le HTML.
    public function testD3SansEtiquetteNiJauge(): void
    {
        $html = $this->rendre(Evenement::DuoDissous, null);

        $this->assertStringContainsString('bloc-evenement--dissous', $html);
        $this->assertStringNotContainsString('bloc-evenement__etiquette', $html);
        $this->assertStringNotContainsString('jauge-pv', $html);
        $this->assertStringNotContainsString('data-penalite', $html);
        $this->assertStringContainsString('<img class="illustration bloc-evenement__illustration" src="medias/illustration-evenement.svg" alt="">', $html);
    }

    // D5 : variante --zero, jauge pleine sans cœur perdu.
    public function testD5MontreLaJaugePleine(): void
    {
        $html = $this->rendre(Evenement::PassageAZero, Joueur::PV_DEPART);

        $this->assertStringContainsString('bloc-evenement--zero', $html);
        $this->assertSame(0, substr_count($html, 'jauge-pv__coeur--perdu'));
    }

    // G1 : la section bloc-evenement --erreur en mélange BEM, une action principale vers l'entrée.
    public function testG1PorteLaVarianteErreur(): void
    {
        $titre = 'Page introuvable';
        $texte = 'Rien ici';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/g1-erreur.php';
        $html = ob_get_clean();

        $this->assertStringContainsString('<main class="erreur bloc-evenement bloc-evenement--erreur">', $html);
        $this->assertStringContainsString('<h1 class="erreur__titre bloc-evenement__titre"><span class="texte-ajuste" style="--longueur: 11">Page introuvable</span></h1>', $html);
        $this->assertStringContainsString('<img class="illustration bloc-evenement__illustration" src="medias/illustration-erreur.svg" alt="">', $html);
        $this->assertStringContainsString('class="erreur__lien bouton bloc-evenement__action" href="index.php"', $html);
    }
}
