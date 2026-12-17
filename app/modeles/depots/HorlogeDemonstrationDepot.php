<?php
// Dépôt de l'horloge de démonstration — G2 Horloge de démonstration — Retouches — commun. Une seule ligne, numéro 1 (sql/schema.sql).

class HorlogeDemonstrationDepot
{
    public function __construct(private PDO $pdo) {}

    // Écart en secondes, null tant que la démonstration n'a jamais été réglée.
    public function lireEcart(): ?int
    {
        $requete = $this->pdo->prepare('SELECT ecart_secondes FROM horloge_demonstration WHERE id = ?');
        $requete->execute([1]);
        $ecart = $requete->fetchColumn();
        return $ecart === false ? null : (int) $ecart;
    }

    // Crée la ligne au premier réglage, la remplace ensuite. $reglage est l'heure réelle, jamais l'heure simulée.
    // GREATEST : deux réglages simultanés (deux téléphones) calculés sur le même écart ne font jamais reculer l'heure, le plus grand écart l'emporte (spec #165).
    public function enregistrer(int $ecartSecondes, DateTimeImmutable $reglage): void
    {
        $this->pdo->prepare(
            'INSERT INTO horloge_demonstration (id, ecart_secondes, date_reglage) VALUES (1, ?, ?)
             ON DUPLICATE KEY UPDATE date_reglage = IF(VALUES(ecart_secondes) > ecart_secondes, VALUES(date_reglage), date_reglage), ecart_secondes = GREATEST(ecart_secondes, VALUES(ecart_secondes))'
        )->execute([$ecartSecondes, $reglage->format('Y-m-d H:i:s')]);
    }
}
