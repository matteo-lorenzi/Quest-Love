<?php
// Dépôt de l'horloge de démonstration — G2 Horloge de démonstration — Retouches — commun. Une seule ligne, numéro 1 (sql/schema.sql).

class HorlogeDemonstrationDepot
{
    public function __construct(private PDO $pdo) {}

    // Écart en secondes, null tant que la démonstration n'a jamais été réglée.
    public function lireEcart(): ?int
    {
        $ecart = $this->pdo->query('SELECT ecart_secondes FROM horloge_demonstration WHERE id = 1')->fetchColumn();
        return $ecart === false ? null : (int) $ecart;
    }

    // Crée la ligne au premier réglage, la remplace ensuite. $reglage est l'heure réelle, jamais l'heure simulée.
    public function enregistrer(int $ecartSecondes, DateTimeImmutable $reglage): void
    {
        $this->pdo->prepare(
            'INSERT INTO horloge_demonstration (id, ecart_secondes, date_reglage) VALUES (1, ?, ?)
             ON DUPLICATE KEY UPDATE ecart_secondes = VALUES(ecart_secondes), date_reglage = VALUES(date_reglage)'
        )->execute([$ecartSecondes, $reglage->format('Y-m-d H:i:s')]);
    }
}
