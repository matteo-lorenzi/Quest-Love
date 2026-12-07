<?php
// Tests de la vue a2-inscription : les messages d'erreur de chaque cas d'ErreurInscription — A2 Inscription — parcours 1 (appairage) — lot 1 — A.

use PHPUnit\Framework\TestCase;

// Vue.php définit e() ; il n'a aucune dépendance au chargement.
require_once __DIR__ . '/../app/noyau/Vue.php';

class InscriptionVueTest extends TestCase
{
    private const REPLI = 'Ce champ est incorrect.';

    // Rend la vue comme Vue::rendre le ferait, sans gabarit : seul le corps de l'écran nous intéresse.
    private function rendre(array $erreurs): string
    {
        $identifiant = '';
        $pseudo = '';
        $attente = null;
        $codeRecu = null;
        $jeton = 'x';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/a2-inscription.php';
        return ob_get_clean();
    }

    // Chaque cas a un message propre dans au moins un champ ; dans les autres, le repli explicite « Ce champ est incorrect. » s'affiche.
    public function testChaqueCasDErreurAUnMessageOuLeRepli(): void
    {
        foreach (ErreurInscription::cases() as $cas) {
            $html = $this->rendre(['identifiant' => [$cas], 'pseudo' => [$cas], 'mdp' => [$cas]]);
            $this->assertSame(3, substr_count($html, 'class="formulaire__erreur"'), $cas->name);
            $this->assertLessThan(3, substr_count($html, self::REPLI), "$cas->name n'a de message dans aucun champ");
        }
    }

    // Briques champ et zone-erreur des trames : chaque champ est cerné, son erreur en texte à côté de lui, liée par aria-describedby.
    public function testChampsEtZonesDErreur(): void
    {
        $html = $this->rendre(['pseudo' => [ErreurInscription::Vide]]);

        $this->assertSame(3, substr_count($html, 'class="formulaire__champ champ"'));
        $this->assertStringContainsString('<ul class="formulaire__erreurs zone-erreur" id="erreur-pseudo">', $html);
        $this->assertStringContainsString('aria-describedby="regle-pseudo erreur-pseudo"', $html);
        $this->assertStringContainsString('formulaire__lien-alternatif', $html);
    }

    // A2, parcours 1 : en-tête sans flèche retour, le lien alternatif mène à A3 (cadrage § 16, décision du 07/12).
    public function testEnTeteSansRetour(): void
    {
        $html = $this->rendre([]);

        $this->assertStringContainsString('<header class="entete-ecran entete-ecran--sans-retour">', $html);
        $this->assertStringNotContainsString('entete-ecran__retour', $html);
        $this->assertStringContainsString('href="index.php?ecran=connexion"', $html);
    }

    // Une chaîne restée en session au lieu d'un cas ne plante pas la vue : message du même nom, ou repli.
    public function testUneChaineEnSessionNePlantePas(): void
    {
        $html = $this->rendre(['identifiant' => ['Longueur'], 'pseudo' => ['inconnu']]);

        $this->assertStringContainsString('doit faire de', $html);
        $this->assertStringContainsString(self::REPLI, $html);
    }
}
