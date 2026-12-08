<?php
// Tests de la vue c1-accueil et de ses briques (jauge-pv, initiales, barre basse) — C1 Accueil — parcours 2 (journée de jeu) — refonte graphique (lot 1) — B.

use PHPUnit\Framework\TestCase;

// Vue.php définit e() et longueurVisible() ; les deux contrôleurs donnent le paramètre d'origine des liens vers F2 et B3. Les entités viennent du chargement automatique de l'amorce.
require_once __DIR__ . '/../app/noyau/Vue.php';
require_once __DIR__ . '/../app/controleurs/ReglesControleur.php';
require_once __DIR__ . '/../app/controleurs/QuitterDuoControleur.php';

class AccueilVueTest extends TestCase
{
    // Rend la vue comme Vue::rendre le ferait, sans gabarit d'en-tête ni de pied ; la barre basse est incluse par la vue elle-même.
    private function rendre(EtatAccueil $etat, int $pv = 3, ?int $pvPartenaire = 5, ?Defi $defi = null, string $pseudo = 'Jade', string $nomPartenaire = 'Owen'): string
    {
        $vue = 'c1-accueil';
        $partenaire = $pvPartenaire === null ? null : $nomPartenaire;
        $defiEnvoye = null;
        $confirmerNon = false;
        $message = null;
        $jeton = 'jeton-de-test';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/c1-accueil.php';
        return ob_get_clean();
    }

    // Jauge des deux colonnes : un cœur par point de départ, les points perdus en creux, cœurs cachés au lecteur d'écran, chiffre en texte (cadrage § 8.5, § 9).
    public function testLaJaugeMontreLesCoeursPerdusEtLeChiffreEnTexte(): void
    {
        $html = $this->rendre(EtatAccueil::ATirer, pv: 3);

        $this->assertSame(2 * Joueur::PV_DEPART, preg_match_all('#<svg class="jauge-pv__coeur[^"]*" aria-hidden="true"#', $html));
        $this->assertSame(Joueur::PV_DEPART - 3, substr_count($html, 'jauge-pv__coeur--perdu'));
        $this->assertStringContainsString('<span class="jauge-pv__chiffre">3 PV</span>', $html);
        $this->assertStringContainsString('<span class="jauge-pv__chiffre">' . Joueur::PV_DEPART . ' PV</span>', $html);
        $this->assertSame(2, substr_count($html, 'class="jauge-pv jauge-pv--colonne socle-c1__pv"'));
    }

    // Les bulles d'initiales sont cachées au lecteur d'écran, le pseudo reste écrit en texte à côté, échappé.
    public function testLesInitialesSontCacheesEtLePseudoEcritEnTexte(): void
    {
        $html = $this->rendre(EtatAccueil::ATirer, pseudo: 'éva <b>');

        $this->assertStringContainsString('<span class="initiales initiales--joueur socle-c1__initiales" aria-hidden="true">É</span>', $html);
        $this->assertStringContainsString('<span class="initiales initiales--partenaire socle-c1__initiales" aria-hidden="true">O</span>', $html);
        $this->assertStringContainsString('<p class="socle-c1__pseudo texte-ajuste" style="--longueur: 7">éva &lt;b&gt;</p>', $html);
        $this->assertStringContainsString('<p class="socle-c1__pseudo texte-ajuste" style="--longueur: 4">Owen</p>', $html);
    }

    // Spec #160 : la taille du pseudo du partenaire se calcule sur ce que voit le joueur. Un émoji composé (famille : sept points de code) compte pour un,
    // et le pseudo reste entier dans la page, pour le lecteur d'écran, même quand l'écran l'abrège (cadrage § 9).
    public function testLaLongueurDuPseudoDuPartenaireCompteLesCaracteresVisibles(): void
    {
        $html = $this->rendre(EtatAccueil::ATirer, nomPartenaire: "Tom \u{1F469}\u{200D}\u{1F469}\u{200D}\u{1F467}\u{200D}\u{1F466}");

        $this->assertStringContainsString(
            "<p class=\"socle-c1__pseudo texte-ajuste\" style=\"--longueur: 5\">Tom \u{1F469}\u{200D}\u{1F469}\u{200D}\u{1F467}\u{200D}\u{1F466}</p>",
            $html,
        );
    }

    // Sans partenaire : « ton partenaire » écrit, sans bulle d'initiale qui ne désignerait personne, et sans sa jauge.
    public function testSansPartenaireNiBulleNiJauge(): void
    {
        $html = $this->rendre(EtatAccueil::JourneeBlanche, pvPartenaire: null);

        $this->assertStringNotContainsString('initiales--partenaire', $html);
        $this->assertStringContainsString('<p class="socle-c1__pseudo texte-ajuste" style="--longueur: 14">ton partenaire</p>', $html);
        $this->assertSame(1, substr_count($html, 'class="jauge-pv jauge-pv--colonne socle-c1__pv"'));
    }

    // Barre basse : Accueil actif, Gages et Historique indisponibles sans lien mais nommés, chaque picto caché derrière son libellé en texte masqué.
    public function testLaBarreBasseNommeChaqueOngletEtNeLiePasLesIndisponibles(): void
    {
        $html = $this->rendre(EtatAccueil::ATirer);

        $this->assertStringContainsString('href="index.php?ecran=accueil" aria-current="page"', $html);
        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
        $this->assertSame(2, substr_count($html, '<span class="navigation__onglet navigation__onglet--indisponible">'));
        $this->assertStringContainsString('<span class="texte-masque">Gages, bientôt</span>', $html);
        $this->assertStringContainsString('<span class="texte-masque">Historique, bientôt</span>', $html);
        $this->assertStringNotContainsString('ecran=gages', $html);
        $this->assertStringNotContainsString('ecran=historique', $html);
        $this->assertSame(4, preg_match_all('#<svg class="navigation__picto" aria-hidden="true"#', $html));
    }

    // Chaque état de l'accueil donne son modificateur au socle et à la zone d'action, aux noms des trames ; l'en-tête est sans retour.
    public function testChaqueEtatPorteSesClassesDeTrame(): void
    {
        $modificateurs = [
            'question', 'attente-partenaire', 'a-tirer', 'defi-envoye', 'defi-revele',
            'defi-en-cours', 'defi-realise', 'journee-blanche', 'journee-blanche-sans-choix', 'premier-jour-demain',
        ];
        foreach (EtatAccueil::cases() as $rang => $etat) {
            $html = $this->rendre($etat);
            $this->assertStringContainsString('class="socle-c1 socle-c1--' . $modificateurs[$rang] . '"', $html, $etat->name);
            $this->assertStringContainsString('class="socle-c1__action zone-action zone-action--' . $modificateurs[$rang] . '"', $html, $etat->name);
            $this->assertStringContainsString('class="entete-ecran entete-ecran--sans-retour"', $html, $etat->name);
        }
    }

    // État 6 : la carte du jour est un résumé dans la zone d'action ; sans défi transmis (état 5, révélé mais pas découvert), aucune carte.
    public function testLaCarteDuJourEstUnResumeDansLaZoneDAction(): void
    {
        $defi = new Defi(1, 'Trois compliments', 'Fais trois compliments sincères à ton partenaire.', 1, 'Complicité');

        $html = $this->rendre(EtatAccueil::DefiEnCours, defi: $defi);
        $this->assertStringContainsString('<article class="carte-defi carte-defi--resume zone-action__carte">', $html);
        $this->assertStringContainsString('Trois compliments', $html);

        $this->assertStringNotContainsString('carte-defi', $this->rendre(EtatAccueil::DefiRevele));
    }
}
