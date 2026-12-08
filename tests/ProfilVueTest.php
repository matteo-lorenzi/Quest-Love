<?php
// Tests de la vue f1-profil — F1 Profil — parcours Profil, duo et système — lot 1 — A.

use PHPUnit\Framework\TestCase;

// Vue.php définit e() et longueurVisible() ; les deux contrôleurs donnent le paramètre d'origine des liens vers B3 et F2. Aucun n'a de dépendance au chargement.
require_once __DIR__ . '/../app/noyau/Vue.php';
require_once __DIR__ . '/../app/controleurs/ReglesControleur.php';
require_once __DIR__ . '/../app/controleurs/QuitterDuoControleur.php';

class ProfilVueTest extends TestCase
{
    // Rend la vue comme Vue::rendre le ferait, sans gabarit d'en-tête ni de pied : variante « duo activé » par défaut, « sans duo » si $sansDuo.
    private function rendre(bool $sansDuo = false, string $pseudo = 'Léa <b>', string $nomPartenaire = 'Tom'): string
    {
        $vue = 'f1-profil';
        $identifiant = 'lea.martin&co';
        $carteDuo = !$sansDuo;
        $partenaire = $sansDuo ? null : $nomPartenaire;
        $barre = !$sansDuo;
        $retour = $sansDuo ? 'salle-attente' : null;
        $jeton = 'jeton-de-test';
        ob_start();
        require __DIR__ . '/../app/vues/ecrans/f1-profil.php';
        return ob_get_clean();
    }

    // Le joueur relit son pseudo et son identifiant de connexion, échappés et entiers (la coupe « … » est celle de la feuille de style).
    public function testLePseudoEtLIdentifiantSontAffichesEchappes(): void
    {
        $html = $this->rendre();
        $this->assertStringContainsString('Léa &lt;b&gt;', $html);
        $this->assertStringContainsString('lea.martin&amp;co', $html);
        $this->assertStringContainsString('Tu es en duo avec Tom', $html);
    }

    // Sections des trames : identité, carte du duo à initiales cachées au lecteur d'écran (pseudo du partenaire en texte), liste de liens, zone sensible ; en-tête sans retour avec duo.
    public function testLesSectionsPortentLeursClassesEtLesInitialesSontCachees(): void
    {
        $html = $this->rendre();

        $this->assertStringContainsString('<header class="entete-ecran entete-ecran--sans-retour">', $html);
        $this->assertStringContainsString('<p class="identite__pseudo texte-ajuste" style="--longueur: 7">Léa &lt;b&gt;</p>', $html);
        $this->assertStringContainsString('<span class="identite__identifiant texte-ajuste" style="--longueur: 13">lea.martin&amp;co</span>', $html);
        $this->assertStringContainsString('<span class="initiales initiales--joueur carte-duo__initiales" aria-hidden="true">L</span>', $html);
        $this->assertStringContainsString('<span class="initiales initiales--partenaire carte-duo__initiales" aria-hidden="true">T</span>', $html);
        $this->assertStringContainsString('<p class="carte-duo__texte texte-ajuste" style="--longueur: 21">Tu es en duo avec Tom</p>', $html);
        $this->assertSame(3, substr_count($html, 'class="liste-liens__lien"'));
        $this->assertStringContainsString('class="zone-sensible__lien bouton bouton--secondaire"', $html);
        $this->assertStringContainsString('class="zone-sensible__lien zone-sensible__lien--discret lien"', $html);
    }

    // Spec #160 : la taille du pseudo se calcule sur ce que voit le joueur. Un émoji composé (famille : sept points de code) compte pour un caractère,
    // et le pseudo reste entier dans la page, pour le lecteur d'écran, même quand l'écran l'abrège (cadrage § 9).
    public function testLaLongueurDuPseudoCompteLesCaracteresVisibles(): void
    {
        $html = $this->rendre(pseudo: "Zoé \u{1F469}\u{200D}\u{1F469}\u{200D}\u{1F467}\u{200D}\u{1F466}");

        $this->assertStringContainsString(
            "<p class=\"identite__pseudo texte-ajuste\" style=\"--longueur: 5\">Zoé \u{1F469}\u{200D}\u{1F469}\u{200D}\u{1F467}\u{200D}\u{1F466}</p>",
            $html,
        );
    }

    // Spec #160 : sur la carte du duo, la longueur est celle de la phrase que voit le joueur, émoji composé compté pour un, pseudo du partenaire entier dans la page.
    public function testLaLongueurDeLaCarteDuoCompteLesCaracteresVisibles(): void
    {
        $html = $this->rendre(nomPartenaire: "Tom \u{1F469}\u{200D}\u{1F469}\u{200D}\u{1F467}\u{200D}\u{1F466}");

        $this->assertStringContainsString(
            "<p class=\"carte-duo__texte texte-ajuste\" style=\"--longueur: 23\">Tu es en duo avec Tom \u{1F469}\u{200D}\u{1F469}\u{200D}\u{1F467}\u{200D}\u{1F466}</p>",
            $html,
        );
    }

    // Sans duo : ni carte du duo ni initiales, l'en-tête garde sa flèche.
    public function testSansDuoNiCarteDuoNiInitiales(): void
    {
        $html = $this->rendre(sansDuo: true);

        $this->assertStringNotContainsString('carte-duo', $html);
        $this->assertStringNotContainsString('initiales', $html);
        $this->assertStringContainsString('<header class="entete-ecran">', $html);
    }

    // La déconnexion est un formulaire POST vers deconnexion qui porte le jeton : un aperçu de lien ne déconnecte pas.
    public function testLaDeconnexionEstUnPostAvecJeton(): void
    {
        $html = $this->rendre();
        $this->assertMatchesRegularExpression(
            '#<form method="post" action="index\.php\?ecran=deconnexion">\s*<input type="hidden" name="jeton" value="jeton-de-test">#',
            $html,
        );
    }

    // Duo activé : la barre basse porte l'onglet Profil, actif ; « Règles du jeu » et « Quitter mon duo » reviennent au profil.
    public function testLaBarreEtLesLiensReviennentAuProfil(): void
    {
        $html = $this->rendre();
        $this->assertStringContainsString('href="index.php?ecran=profil" aria-current="page"', $html);
        $this->assertStringContainsString('href="index.php?ecran=regles&amp;origine=profil"', $html);
        $this->assertStringContainsString('href="index.php?ecran=quitter-duo&amp;origine=profil"', $html);
    }

    // Sans duo : ni ligne du duo, ni « Quitter mon duo », ni barre basse ; « Supprimer mon compte » reste et la flèche ← mène à B1.
    public function testSansDuoNiDuoNiBarreMaisSuppressionEtRetourALaSalleDAttente(): void
    {
        $html = $this->rendre(sansDuo: true);
        $this->assertStringNotContainsString('Tu es en duo avec', $html);
        $this->assertStringNotContainsString('Quitter mon duo', $html);
        $this->assertStringNotContainsString('aria-current="page"', $html);
        $this->assertStringContainsString('Supprimer mon compte', $html);
        $this->assertStringContainsString('href="index.php?ecran=salle-attente" aria-label="Retour"', $html);
    }
}
