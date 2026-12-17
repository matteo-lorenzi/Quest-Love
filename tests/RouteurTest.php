<?php
// Tests de Routeur::redirectionAcces — préconditions d'accès (étape 5, doc technique § 3.6) — parcours 1 (appairage) — lot 1 — commun.

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Le routeur n'est pas dans l'autochargement des tests (couche modèle seulement) ; son fichier n'a aucune dépendance au chargement.
require_once __DIR__ . '/../app/noyau/Routeur.php';
// Les exceptions de sortie, le jeton CSRF, le rendu et le contrôleur de G2, pour jouer les étapes 2 à 6 de Routeur::traiter sur G2.
require_once __DIR__ . '/../app/noyau/ErreurHttp.php';
require_once __DIR__ . '/../app/noyau/Redirection.php';
require_once __DIR__ . '/../app/noyau/Securite.php';
require_once __DIR__ . '/../app/noyau/Vue.php';
require_once __DIR__ . '/../app/controleurs/HorlogeDemonstrationControleur.php';

class RouteurTest extends TestCase
{
    // Superglobales que les tests de Routeur::traiter remplacent : rendues telles quelles après chaque test.
    private array $session;
    private array $get;
    private array $post;
    private ?string $methodeHttp;

    protected function setUp(): void
    {
        $this->session = $_SESSION ?? [];
        $this->get = $_GET;
        $this->post = $_POST;
        $this->methodeHttp = $_SERVER['REQUEST_METHOD'] ?? null;
    }

    protected function tearDown(): void
    {
        $_SESSION = $this->session;
        $_GET = $this->get;
        $_POST = $this->post;
        if ($this->methodeHttp === null) {
            unset($_SERVER['REQUEST_METHOD']);
        } else {
            $_SERVER['REQUEST_METHOD'] = $this->methodeHttp;
        }
    }

    public static function cas(): array
    {
        return [
            'public, visiteur' => [NiveauAcces::Public, false, null, null],
            'connecte, visiteur' => [NiveauAcces::Connecte, false, null, 'connexion'],
            'duo, visiteur' => [NiveauAcces::Duo, false, null, 'connexion'],
            'jeu, visiteur' => [NiveauAcces::Jeu, false, null, 'connexion'],
            'connecte, sans duo' => [NiveauAcces::Connecte, true, EtapeAcces::SansDuo, null],
            'duo, sans duo' => [NiveauAcces::Duo, true, EtapeAcces::SansDuo, 'salle-attente'],
            'duo, compte disparu' => [NiveauAcces::Duo, true, null, 'salle-attente'],
            'duo, onboarding a faire' => [NiveauAcces::Duo, true, EtapeAcces::OnboardingAFaire, null],
            'duo, attente' => [NiveauAcces::Duo, true, EtapeAcces::Attente, null],
            'jeu, sans duo' => [NiveauAcces::Jeu, true, EtapeAcces::SansDuo, 'salle-attente'],
            'jeu, onboarding a faire' => [NiveauAcces::Jeu, true, EtapeAcces::OnboardingAFaire, 'onboarding'],
            'jeu, attente du partenaire' => [NiveauAcces::Jeu, true, EtapeAcces::Attente, 'onboarding'],
            'jeu, acces au jeu' => [NiveauAcces::Jeu, true, EtapeAcces::AccesAuJeu, null],
        ];
    }

    // Le verrou 'jeu' (§ 3.6) : un écran de jeu n'est ouvert qu'aux deux joueurs ayant fini l'onboarding, quel que soit le chemin d'arrivée.
    #[DataProvider('cas')]
    public function testRedirectionAcces(NiveauAcces $acces, bool $connecte, ?EtapeAcces $etape, ?string $attendu): void
    {
        $this->assertSame($attendu, Routeur::redirectionAcces($acces, $connecte, $etape));
    }

    // F1 Profil : ouvert à tout joueur connecté, hors du verrou du jeu (cadrage § 8.5), donc aussi sans duo ou en attente du partenaire.
    // Aucune méthode POST : un POST, même avec un jeton valide, reçoit G1 (405) à l'étape 6.
    public function testLeProfilEstOuvertAuJoueurConnecteSansVerrouNiPost(): void
    {
        [$classe, $methodeGet, $methodePost, $acces] = Routeur::ECRANS['profil'];
        $this->assertSame(['ProfilControleur', 'afficher'], [$classe, $methodeGet]);
        $this->assertNull($methodePost);
        $this->assertSame('connexion', Routeur::redirectionAcces($acces, false, null));
        foreach (EtapeAcces::cases() as $etape) {
            $this->assertNull(Routeur::redirectionAcces($acces, true, $etape), $etape->name);
        }
    }

    // F3 Suppression de compte : ouverte à tout joueur connecté, sans duo et pendant l'onboarding compris (cadrage § 8.5) ; le visiteur va à la connexion.
    public function testLaSuppressionDeCompteEstOuverteAuJoueurConnecte(): void
    {
        [$classe, $methodeGet, $methodePost, $acces] = Routeur::ECRANS['supprimer-compte'];
        $this->assertSame(['SupprimerCompteControleur', 'afficher', 'supprimer'], [$classe, $methodeGet, $methodePost]);
        $this->assertSame('connexion', Routeur::redirectionAcces($acces, false, null));
        foreach (EtapeAcces::cases() as $etape) {
            $this->assertNull(Routeur::redirectionAcces($acces, true, $etape), $etape->name);
        }
    }

    // G2 Horloge de démonstration (parcours de démonstration, spec #165) : publique, affichage en GET, réglage seulement en POST.
    public function testLHorlogeDeDemonstrationRegleSeulementEnPost(): void
    {
        $this->assertSame(['HorlogeDemonstrationControleur', 'afficher', 'regler', NiveauAcces::Public], Routeur::ECRANS['horloge']);
    }

    // Démonstration désactivée : G2 répond comme un écran inconnu (G1, 404), en GET comme en POST jeton compris.
    public function testDemonstrationDesactiveeLHorlogeEstIntrouvable(): void
    {
        $this->assertSame(404, $this->statutDeLaRequete('GET', false));
        $this->assertSame(404, $this->statutDeLaRequete('POST', false, Securite::jeton()));
    }

    // Démonstration active : un réglage sans jeton CSRF, ou avec un faux, est refusé (G1, 403) avant tout appel du contrôleur (§ 3.7).
    public function testDemonstrationActiveUnReglageSansJetonEstRefuse(): void
    {
        $this->assertSame(403, $this->statutDeLaRequete('POST', true));
        $this->assertSame(403, $this->statutDeLaRequete('POST', true, 'faux-jeton'));
    }

    // Démonstration active : un GET qui porte un moment (lien partagé, rechargement) affiche G2 sans rien régler, l'écart reste celui d'avant (spec #165, § 2.4).
    // G2 montre l'heure du jeu au format du pied de page.
    public function testDemonstrationActiveUnGetAvecUnMomentNeChangePasLEcart(): void
    {
        $pdo = Bdd::connexion();
        viderLaBase($pdo);
        $heure = new DateTimeImmutable('2026-12-17 15:10:00');
        $_SESSION = ['jeton' => bin2hex(random_bytes(32))];
        $_GET = ['ecran' => 'horloge', 'moment' => 'minuit'];
        $_POST = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';

        // Vue::rendre laisse son tampon ouvert (index.php termine la requête) : le test le referme lui-même.
        $niveau = ob_get_level();
        try {
            Routeur::traiter($pdo, $heure, $heure, true);
        } finally {
            $html = '';
            while (ob_get_level() > $niveau) {
                $html = ob_get_clean() . $html;
            }
        }

        $this->assertNull((new HorlogeDemonstrationDepot($pdo))->lireEcart());
        $this->assertStringContainsString('jeudi 17/12 à 15 h 10', $html);
    }

    // Joue la requête sur ?ecran=horloge pour un visiteur et rend le code de G1 levé par le routeur.
    private function statutDeLaRequete(string $methode, bool $demonstration, ?string $jeton = null): int
    {
        $_SESSION = ['jeton' => $_SESSION['jeton'] ?? bin2hex(random_bytes(32))];
        $_GET = ['ecran' => 'horloge'];
        $_POST = $jeton === null ? [] : ['jeton' => $jeton];
        $_SERVER['REQUEST_METHOD'] = $methode;
        $heure = new DateTimeImmutable('2026-12-17 15:10:00');
        try {
            Routeur::traiter(Bdd::connexion(), $heure, $heure, $demonstration);
        } catch (ErreurHttp $erreur) {
            return $erreur->statut;
        }
        $this->fail('Le routeur aurait dû répondre par G1.');
    }
}
