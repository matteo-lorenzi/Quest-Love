<?php
// Moment que G2 Horloge de démonstration peut viser — parcours de démonstration (soutenance) — Retouches — commun. Liste fermée : aucune heure saisie (spec #165).

enum MomentDemonstration: string
{
    case Midi = 'midi';
    case Minuit = 'minuit';
    case Lendemain = 'lendemain';

    // Valeur reçue du formulaire de G2 (mixed : absente, chaîne ou tableau) ; null pour tout ce qui n'est pas l'un des trois moments.
    public static function lire(mixed $valeur): ?self
    {
        return is_string($valeur) ? self::tryFrom($valeur) : null;
    }
}
