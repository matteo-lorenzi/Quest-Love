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
}
