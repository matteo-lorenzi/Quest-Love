<?php
// Tests de HorlogeDemonstrationService — G2 Horloge de démonstration — parcours de démonstration (soutenance) — Retouches — commun. L'heure réelle est passée par le test (doc technique § 3.8).

use PHPUnit\Framework\TestCase;

class HorlogeDemonstrationServiceTest extends TestCase
{
    private PDO $pdo;
    private HorlogeDemonstrationService $service;

    protected function setUp(): void
    {
        $this->pdo = Bdd::connexion();
        viderLaBase($this->pdo);
        $this->service = HorlogeDemonstrationService::construire($this->pdo);
    }

    // Démonstration activée mais jamais réglée : l'heure du jeu est l'heure réelle.
    public function testSansEcartLHeureDuJeuEstLHeureReelle(): void
    {
        $reelle = new DateTimeImmutable('2026-12-17 15:10:00');

        $this->assertEquals($reelle, $this->service->heureDuJeu($reelle));
    }

    // Écart de 8 h 49 écrit en base : à 15 h 10 réelles il est 23 h 59 dans le jeu, et l'heure simulée avance avec l'heure réelle (minuit une minute plus tard).
    public function testAvecUnEcartLHeureDuJeuEstLHeureReellePlusLEcart(): void
    {
        $reelle = new DateTimeImmutable('2026-12-17 15:10:00');
        (new HorlogeDemonstrationDepot($this->pdo))->enregistrer(8 * 3600 + 49 * 60, $reelle);

        $this->assertSame('2026-12-17 23:59:00', $this->service->heureDuJeu($reelle)->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-18 00:00:00', $this->service->heureDuJeu($reelle->modify('+1 minute'))->format('Y-m-d H:i:s'));
    }

    // Déroulé de la spec, étape 4 : à 15 h 10, « 23 h 59 » donne 23 h 59 le jour même ; une minute plus tard il est minuit (expiration, D1).
    public function testMinuitA15h10Donne23h59LeJourMeme(): void
    {
        $reelle = new DateTimeImmutable('2026-12-17 15:10:00');

        $this->assertSame('2026-12-17 23:59', $this->regler(MomentDemonstration::Minuit, $reelle));
        $this->assertSame('2026-12-18 00:00', $this->service->heureDuJeu($reelle->modify('+1 minute'))->format('Y-m-d H:i'));
    }

    // Déroulé de la spec, étape 3 : à 23 h 59 simulées, « 11 h 59 » vise le lendemain, jamais le jour même (révélation ou journée blanche, C1).
    public function testMidiA23h59SimuleesDonne11h59LeLendemain(): void
    {
        $reelle = new DateTimeImmutable('2026-12-17 15:10:00');
        $this->regler(MomentDemonstration::Minuit, $reelle);

        $this->assertSame('2026-12-18 11:59', $this->regler(MomentDemonstration::Midi, $reelle));
    }

    // Déroulé de la spec, étape 5 : « Lendemain 9 h » suit la date simulée (déjà le 18 après « 23 h 59 » puis « 11 h 59 »), pas la date réelle du 17 (nouvelle journée, C1, C2).
    public function testLendemainDonne9hDuJourSuivantLaDateSimulee(): void
    {
        $reelle = new DateTimeImmutable('2026-12-17 15:10:00');
        $this->regler(MomentDemonstration::Minuit, $reelle);
        $this->regler(MomentDemonstration::Midi, $reelle);

        $this->assertSame('2026-12-19 09:00', $this->regler(MomentDemonstration::Lendemain, $reelle));
    }

    // Deux réglages successifs ne font jamais reculer l'heure simulée : le même bouton deux fois vise l'occurrence suivante (récit 8 de la spec).
    public function testDeuxReglagesSuccessifsNeFontJamaisReculerLHeure(): void
    {
        $reelle = new DateTimeImmutable('2026-12-17 15:10:00');

        $this->assertSame('2026-12-18 09:00', $this->regler(MomentDemonstration::Lendemain, $reelle));
        $this->assertSame('2026-12-18 11:59', $this->regler(MomentDemonstration::Midi, $reelle));
        $this->assertSame('2026-12-19 11:59', $this->regler(MomentDemonstration::Midi, $reelle));
        $this->assertSame('2026-12-19 23:59', $this->regler(MomentDemonstration::Minuit, $reelle));
        $this->assertSame('2026-12-20 09:00', $this->regler(MomentDemonstration::Lendemain, $reelle));
    }

    // Jour du passage à l'heure d'été (28/03/2027, journée de 23 h) et du retour à l'heure d'hiver (31/10/2027, 25 h) : heure murale attendue (cadrage § 6.3).
    public function testUnJourDeChangementDHeureLesMomentsTombentSurLHeureMurale(): void
    {
        foreach (['2027-03-28', '2027-10-31'] as $jour) {
            viderLaBase($this->pdo);
            // 1 h 30 réelles le jour même : avant le changement d'heure de 2 h ou 3 h.
            $this->assertSame("$jour 23:59", $this->regler(MomentDemonstration::Minuit, new DateTimeImmutable("$jour 01:30")), $jour);

            viderLaBase($this->pdo);
            // La veille à 15 h : « Lendemain 9 h » traverse le changement d'heure.
            $veille = (new DateTimeImmutable("$jour 15:00"))->modify('-1 day');
            $this->assertSame("$jour 09:00", $this->regler(MomentDemonstration::Lendemain, $veille), $jour);
        }
    }

    // G2 n'accepte que les trois moments de ses boutons : aucune heure saisie, aucun « heure réelle » (spec #165, récit 18).
    public function testUnMomentInconnuEstRefuse(): void
    {
        $this->assertSame(MomentDemonstration::Midi, MomentDemonstration::lire('midi'));
        foreach (['2026-12-18 09:00', 'heure-reelle', 'MIDI', '', null, ['midi']] as $valeur) {
            $this->assertNull(MomentDemonstration::lire($valeur), var_export($valeur, true));
        }
    }

    // Règle le moment à l'heure du jeu que le routeur transmettrait pour cette heure réelle, puis rend l'heure simulée obtenue, à la minute.
    private function regler(MomentDemonstration $moment, DateTimeImmutable $reelle): string
    {
        $this->service->regler($moment, $this->service->heureDuJeu($reelle));
        return $this->service->heureDuJeu($reelle)->format('Y-m-d H:i');
    }
}
