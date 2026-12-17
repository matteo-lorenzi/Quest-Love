<?php
// Horloge de démonstration — G2 Horloge de démonstration — parcours de démonstration (soutenance) — Retouches — commun (doc technique § 3.8).
// Appelé par public/index.php seulement quand la configuration active la démonstration : il ne lit jamais l'horloge, il reçoit l'heure réelle.

class HorlogeDemonstrationService
{
    public function __construct(private HorlogeDemonstrationDepot $horloge) {}

    public static function construire(PDO $pdo): self
    {
        return new self(new HorlogeDemonstrationDepot($pdo));
    }

    // Heure réelle plus l'écart enregistré, ou l'heure réelle si aucun écart n'a été réglé.
    public function heureDuJeu(DateTimeImmutable $reelle): DateTimeImmutable
    {
        $ecart = $this->horloge->lireEcart();
        // Addition sur l'horodatage, en secondes réelles : l'écart est une durée, pas une heure murale (un changement d'heure ne le fausse pas).
        return $ecart === null ? $reelle : $reelle->setTimestamp($reelle->getTimestamp() + $ecart);
    }
}
