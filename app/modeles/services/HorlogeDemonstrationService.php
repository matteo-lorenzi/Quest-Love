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

    // G2 : avance l'heure du jeu jusqu'au moment choisi et rend l'heure simulée obtenue.
    // Reçoit l'heure du jeu, la seule que le routeur transmet (§ 3.8) : l'heure réelle s'en déduit en retirant l'écart en vigueur.
    // La cible est toujours après l'heure du jeu : l'écart ne fait que croître, le temps n'avance que vers l'avant (spec #165).
    public function regler(MomentDemonstration $moment, DateTimeImmutable $heureDuJeu): DateTimeImmutable
    {
        $ecart = $this->horloge->lireEcart() ?? 0;
        $aParis = JourneeService::enHeureDeParis($heureDuJeu);
        // Par le calendrier, jamais par addition de secondes : un jour de changement d'heure dure 23 h ou 25 h (cadrage § 6.3).
        $cible = match ($moment) {
            MomentDemonstration::Midi => $this->prochaine(11, $aParis),
            MomentDemonstration::Minuit => $this->prochaine(23, $aParis),
            MomentDemonstration::Lendemain => $aParis->modify('tomorrow')->setTime(9, 0),
        };
        // Le nouvel écart est une durée en secondes réelles, comme celui que lit heureDuJeu.
        $reelle = $heureDuJeu->setTimestamp($heureDuJeu->getTimestamp() - $ecart);
        $this->horloge->enregistrer($cible->getTimestamp() - $reelle->getTimestamp(), $reelle);
        return $cible;
    }

    // Prochaine heure H h 59 strictement après $aParis : celle du jour si elle n'est pas passée, sinon celle du jour suivant, au calendrier.
    private function prochaine(int $heure, DateTimeImmutable $aParis): DateTimeImmutable
    {
        $cible = $aParis->setTime($heure, 59);
        return $cible > $aParis ? $cible : $aParis->modify('tomorrow')->setTime($heure, 59);
    }
}
