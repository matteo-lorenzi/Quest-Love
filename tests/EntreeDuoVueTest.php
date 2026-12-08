<?php
// Tests des vues a3-connexion, b1-salle-attente, b2-onboarding et b3-regles : classes des trames et carte du duo — A3, B1, B2, B3 — parcours 1 (appairage) — refonte graphique (lot 1) — A.

use PHPUnit\Framework\TestCase;

// Vue.php définit e() ; les deux contrôleurs donnent le paramètre d'origine des liens vers F2 et B3. Les énumérations viennent du chargement automatique de l'amorce.
require_once __DIR__ . '/../app/noyau/Vue.php';
require_once __DIR__ . '/../app/controleurs/ReglesControleur.php';
require_once __DIR__ . '/../app/controleurs/QuitterDuoControleur.php';

class EntreeDuoVueTest extends TestCase
{
    // Rend une vue comme Vue::rendre le ferait, sans gabarit, avec les données que son contrôleur lui passe.
    private static function rendre(string $vue, array $donnees): string
    {
        extract($donnees);
        $jeton = 'jeton-de-test';
        ob_start();
        require __DIR__ . "/../app/vues/ecrans/$vue.php";
        return ob_get_clean();
    }

    private static function salleAttente(?RefusCode $refus = null): string
    {
        return self::rendre('b1-salle-attente', [
            'dejaEnDuo' => false, 'code' => 'K7RM-42QX', 'echeance' => new DateTimeImmutable('2026-12-02 14:05'),
            'saisie' => '', 'refus' => $refus, 'attente' => null,
        ]);
    }

    // A3 : erreur sous le champ et erreur générale sont des zone-erreur, chacune dans sa variante.
    public function testConnexionZonesDErreur(): void
    {
        $html = self::rendre('a3-connexion', ['identifiant' => '', 'erreurs' => ['identifiant' => true], 'attente' => null, 'codeRecu' => null]);
        $this->assertStringContainsString('<p class="formulaire__erreur zone-erreur" id="erreur-identifiant">', $html);
        $this->assertSame(2, substr_count($html, 'class="formulaire__champ champ"'));
        // En-tête sans flèche retour, le lien alternatif mène à A2 (cadrage § 16, décision du 07/12).
        $this->assertStringContainsString('<header class="entete-ecran entete-ecran--sans-retour">', $html);
        $this->assertStringNotContainsString('entete-ecran__retour', $html);
        $this->assertStringContainsString('href="index.php?ecran=inscription"', $html);

        $html = self::rendre('a3-connexion', ['identifiant' => '', 'erreurs' => ['general' => true], 'attente' => null, 'codeRecu' => null]);
        $this->assertStringContainsString('class="connexion__erreur formulaire__erreur-generale zone-erreur zone-erreur--generale" id="erreur-general"', $html);
    }

    // B1 : le code dans sa section code-invitation, en tuiles cachées au lecteur d'écran et lu une fois en entier (récit 22), le message d'attente illustré (alt vide), le refus en erreur générale.
    public function testSalleAttenteCodeEtMessage(): void
    {
        $html = self::salleAttente(RefusCode::Expire);

        $this->assertStringContainsString('<section class="code-invitation" aria-labelledby="titre-code">', $html);
        $this->assertStringContainsString('<span class="texte-masque">K7RM-42QX</span>', $html);
        $this->assertStringContainsString('<span class="code-invitation__tuiles" aria-hidden="true">', $html);
        $this->assertSame(8, substr_count($html, 'class="code-invitation__tuile"'));
        $this->assertSame(1, substr_count($html, 'class="code-invitation__separateur"'));
        $this->assertStringContainsString('<div class="message-attente">', $html);
        $this->assertStringContainsString('src="medias/illustration-attente.svg" alt=""', $html);
        $this->assertStringContainsString('zone-erreur zone-erreur--generale" id="erreur-code"', $html);
        $this->assertStringContainsString('class="formulaire__champ champ"', $html);
    }

    // B1 déjà en duo : carte du duo à deux initiales cachées au lecteur d'écran, pseudo du partenaire écrit en texte, échappé.
    public function testSalleAttenteDejaEnDuo(): void
    {
        $html = self::rendre('b1-salle-attente', ['dejaEnDuo' => true, 'pseudo' => 'Jade', 'partenaire' => 'owen <b>']);

        $this->assertStringContainsString('class="message-attente message-attente--deja-en-duo"', $html);
        $this->assertStringContainsString('<span class="initiales initiales--joueur carte-duo__initiales" aria-hidden="true">J</span>', $html);
        $this->assertStringContainsString('<span class="initiales initiales--partenaire carte-duo__initiales" aria-hidden="true">O</span>', $html);
        $this->assertStringContainsString('Tu es en duo avec owen &lt;b&gt;', $html);
        $this->assertStringContainsString('ecran=quitter-duo', $html);
    }

    // B2 : la règle courante en --fil sur le fil, les autres en retrait avant et après elle, progression, un seul h1.
    public function testOnboardingFilDesRegles(): void
    {
        $regles = Regles::toutes();
        $html = self::rendre('b2-onboarding', [
            'attente' => false, 'regle' => $regles[1], 'titres' => array_column($regles, 'titre'), 'etape' => 2, 'total' => 3,
        ]);

        $this->assertStringContainsString('<main class="onboarding etape-onboarding">', $html);
        $this->assertStringContainsString('<p class="onboarding__progression progression progression--onboarding">2 / 3</p>', $html);
        $this->assertStringContainsString('<li class="regle regle--fil" aria-current="step">', $html);
        $this->assertStringContainsString('<li class="etape-onboarding__regle-passee">' . e($regles[0]['titre']) . '</li>', $html);
        $this->assertStringContainsString('<li class="etape-onboarding__regle-a-venir">' . e($regles[2]['titre']) . '</li>', $html);
        $this->assertStringContainsString('src="medias/illustration-regle.svg" alt=""', $html);
        $this->assertSame(1, substr_count($html, '<h1'));

        $derniere = self::rendre('b2-onboarding', [
            'attente' => false, 'regle' => $regles[2], 'titres' => array_column($regles, 'titre'), 'etape' => 3, 'total' => 3,
        ]);
        $this->assertStringContainsString('etape-onboarding--derniere', $derniere);
    }

    // B2 en attente : variante --attente, carte du duo, sans « Passer ».
    public function testOnboardingAttente(): void
    {
        $html = self::rendre('b2-onboarding', ['attente' => true, 'pseudo' => 'Jade', 'partenaire' => 'Owen']);

        $this->assertStringContainsString('class="onboarding etape-onboarding etape-onboarding--attente"', $html);
        $this->assertStringContainsString('class="carte-duo"', $html);
        $this->assertStringNotContainsString('Passer', $html);
    }

    // Spec #160 : le titre d'attente de B2 se règle sur son mot le plus long, le pseudo du partenaire compté en caractères visibles (émoji composé pour un),
    // « partenaire » quand il n'est pas encore connu ; le pseudo reste entier dans la page.
    public function testLeTitreDAttenteSeRegleSurLePseudoDuPartenaire(): void
    {
        $long = str_repeat('W', 30);
        $html = self::rendre('b2-onboarding', ['attente' => true, 'pseudo' => 'Jade', 'partenaire' => $long]);
        $this->assertStringContainsString('<h1 class="onboarding__titre texte-ajuste" style="--longueur: 30">En attente de ' . $long . '</h1>', $html);

        $famille = str_repeat("\u{1F468}\u{200D}\u{1F469}\u{200D}\u{1F467}", 8);
        $html = self::rendre('b2-onboarding', ['attente' => true, 'pseudo' => 'Jade', 'partenaire' => $famille]);
        $this->assertStringContainsString('style="--longueur: 8">En attente de ' . $famille . '</h1>', $html);

        $html = self::rendre('b2-onboarding', ['attente' => true, 'pseudo' => 'Jade', 'partenaire' => null]);
        $this->assertStringContainsString('style="--longueur: 10">En attente de ton partenaire</h1>', $html);
    }

    // B3 : chaque règle en section regle, intertitre et texte.
    public function testReglesEnListe(): void
    {
        $html = self::rendre('b3-regles', ['regles' => Regles::toutes(), 'retour' => 'ecran=accueil']);

        $this->assertSame(count(Regles::toutes()), substr_count($html, '<section class="regle"'));
        $this->assertSame(count(Regles::toutes()), substr_count($html, 'class="regle__titre texte-ajuste"'));
    }

    // Spec #160 : le titre de règle se règle sur son mot le plus long (« partenaire », « tournant »), en B3 comme en B2.
    public function testLeTitreDeRegleSeRegleSurSonMotLePlusLong(): void
    {
        $regles = Regles::toutes();
        $liste = self::rendre('b3-regles', ['regles' => $regles, 'retour' => 'ecran=accueil']);
        $fil = self::rendre('b2-onboarding', [
            'attente' => false, 'regle' => $regles[1], 'titres' => array_column($regles, 'titre'), 'etape' => 2, 'total' => 3,
        ]);

        $this->assertStringContainsString('<h2 class="regle__titre texte-ajuste" id="regle-0" style="--longueur: 10">Un défi pour ton partenaire</h2>', $liste);
        $this->assertStringContainsString('<h2 class="onboarding__titre regle__titre texte-ajuste" style="--longueur: 8">Midi, le grand tournant</h2>', $fil);
    }

    // Spec #160 : le code d'invitation passe sur deux lignes, la première finie par le tiret, chacune réglée sur la moitié la plus longue (cinq caractères, tiret compris).
    // Le lecteur d'écran a le code entier, d'un seul tenant : le texte masqué, hors des lignes de tuiles.
    public function testLeCodeSAfficheEnDeuxMoities(): void
    {
        $html = self::salleAttente();
        $tuile = fn (string $caractere) => '<span class="code-invitation__tuile">' . $caractere . '</span>';
        $ligne = '<span class="code-invitation__ligne texte-ajuste" style="--longueur: 5">';

        $this->assertStringContainsString('<span class="texte-masque">K7RM-42QX</span>', $html);
        $this->assertSame(2, substr_count($html, $ligne));
        $this->assertStringContainsString($ligne . $tuile('K') . $tuile('7') . $tuile('R') . $tuile('M') . '<span class="code-invitation__separateur">-</span></span>', $html);
        $this->assertStringContainsString($ligne . $tuile('4') . $tuile('2') . $tuile('Q') . $tuile('X') . '</span>', $html);
        $this->assertStringNotContainsString('code-invitation__code texte-ajuste', $html);
    }
}
