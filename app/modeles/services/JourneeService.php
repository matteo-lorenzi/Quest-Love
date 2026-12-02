<?php
// Journée de jeu — C1 Accueil — parcours 2 (journée de jeu) — lot 1 — B. Bornes de la journée en Europe/Paris (doc technique § 3.1).

class JourneeService
{
    // Les dépôts sont construits par l'appelant, contrôleur ou test (ADR-0001).
    public function __construct(private ParticipationDepot $participations, private DuoDepot $duos, private MissionDepot $missions) {}

    // Identifiant de journée AAAA-MM-JJ, clé de participation et de tirage.
    public function journee(DateTimeImmutable $maintenant): string
    {
        return $this->enHeureDeParis($maintenant)->format('Y-m-d');
    }

    // Bascule de 12 h du jour : fin des réponses et des choix (cadrage § 4.2).
    public function bascule(DateTimeImmutable $maintenant): DateTimeImmutable
    {
        return $this->enHeureDeParis($maintenant)->modify('today 12:00');
    }

    // Expiration des défis du jour (cadrage § 4.1). « tomorrow » suit le calendrier : 23 h ou 25 h après l'ouverture un jour de changement d'heure.
    public function minuitSuivant(DateTimeImmutable $maintenant): DateTimeImmutable
    {
        return $this->enHeureDeParis($maintenant)->modify('tomorrow');
    }

    public function avantBascule(DateTimeImmutable $maintenant): bool
    {
        return $maintenant < $this->bascule($maintenant);
    }

    // C2 — temps restant pour choisir, nul passé 12 h. Depuis $maintenant, donc décalage de démonstration compris (doc technique § 3.8).
    public function secondesAvantBascule(DateTimeImmutable $maintenant): int
    {
        return max(0, $this->bascule($maintenant)->getTimestamp() - $maintenant->getTimestamp());
    }

    // C2 — part restante de la matinée (minuit → 12 h), en pourcentage entier : la valeur que le cadran dessine sans JavaScript.
    // La matinée dure 11 h ou 13 h un jour de changement d'heure : sa durée est lue au calendrier, jamais écrite.
    public function partRestanteMatinee(DateTimeImmutable $maintenant): int
    {
        $bascule = $this->bascule($maintenant);
        $matinee = $bascule->getTimestamp() - $bascule->modify('today')->getTimestamp();
        return min(100, (int) round(100 * $this->secondesAvantBascule($maintenant) / $matinee));
    }

    // Réponse à « On joue aujourd'hui ? », écrite seulement quand la question se pose encore (état 1) : ni après le non du partenaire (spec #57, récit 4), ni sans duo.
    // Une seconde réponse (double clic, second appareil) est ignorée sans erreur ; la clé unique tranche une course entre deux envois, la première reste définitive.
    // Faux seulement quand une réponse jamais donnée arrive à 12 h ou après (horodatage serveur) : rien n'est écrit et le contrôleur l'explique.
    public function repondre(Joueur $joueur, Reponse $reponse, DateTimeImmutable $maintenant): bool
    {
        $aParis = $this->enHeureDeParis($maintenant);
        if (!$this->avantBascule($maintenant)) {
            // Celui qui avait déjà répondu (page restée ouverte) n'est pas refusé : sa réponse a été prise en compte.
            return $this->participations->trouverParJoueurEtJour($joueur->id, $aParis) !== null;
        }
        if ($this->etatAccueil($joueur, $maintenant) === EtatAccueil::Question) {
            // L'heure de réponse s'écrit en heure de Paris, comme la journée.
            $this->participations->ajouter($joueur->duoId, $joueur->id, $aParis, $reponse, $aParis);
        }
        return true;
    }

    // État de C1 pour ce joueur, déduit de l'activation du duo, des participations du jour et de l'heure ; rien n'est écrit (la journée blanche non plus).
    public function etatAccueil(Joueur $joueur, DateTimeImmutable $maintenant): EtatAccueil
    {
        // Un joueur relu sans duo (dissolution entre-temps) n'a pas de journée : pas de jeu, et la question n'est pas posée.
        if ($joueur->duoId === null) {
            return EtatAccueil::JourneeBlanche;
        }
        // Duo activé à 12 h ou après : la bascule du jour est déjà passée, le premier jour de jeu est le lendemain (cadrage § 4.2).
        // L'activation n'est jamais dans le futur : passé minuit, elle tombe avant la bascule du jour et la question revient.
        $activation = $this->duos->trouverParId($joueur->duoId)?->dateActivation;
        if ($activation !== null && $activation >= $this->bascule($maintenant)) {
            return EtatAccueil::PremierJourDemain;
        }
        $sienne = null;
        $celleDuPartenaire = null;
        foreach ($this->participations->trouverParDuoEtJour($joueur->duoId, $this->enHeureDeParis($maintenant)) as $participation) {
            if ($participation->joueurId === $joueur->id) {
                $sienne = $participation->reponse;
            } else {
                $celleDuPartenaire = $participation->reponse;
            }
        }
        // Un seul non suffit : la question n'est plus posée à l'autre (spec #57, récit 4).
        if ($sienne === Reponse::Non || $celleDuPartenaire === Reponse::Non) {
            return EtatAccueil::JourneeBlanche;
        }
        if ($sienne === Reponse::Oui && $celleDuPartenaire === Reponse::Oui) {
            // Mission reçue révélée (par le rattrapage) : état 5, puis 6 une fois découverte sur C3, puis sa variante une fois validée. Sinon état 4 dès qu'une mission du jour a le joueur pour émetteur.
            [$recue, $envoyee] = $this->missions->trouverParJoueurEtJour($joueur->duoId, $joueur->id, $this->enHeureDeParis($maintenant));
            if ($recue?->dateRevelation !== null) {
                // Seules les missions de la journée sont lues : passé minuit la mission de la veille n'est plus celle du jour, donc une mission expirée ne reste jamais en état 6.
                return match (true) {
                    $recue->statut === StatutMission::Valide => EtatAccueil::DefiRealise,
                    $recue->dateDecouverte !== null => EtatAccueil::DefiEnCours,
                    default => EtatAccueil::DefiRevele,
                };
            }
            // Sans révélation à 12 h, l'un des deux n'a pas choisi : journée blanche pour les deux, même pour celui qui avait choisi.
            if (!$this->avantBascule($maintenant)) {
                return EtatAccueil::JourneeBlancheSansChoix;
            }
            return $envoyee !== null ? EtatAccueil::DefiEnvoye : EtatAccueil::ATirer;
        }
        // Passé 12 h sans les deux oui : l'un des deux n'a pas répondu, la journée est blanche.
        if (!$this->avantBascule($maintenant)) {
            return EtatAccueil::JourneeBlanche;
        }
        if ($sienne === null) {
            return EtatAccueil::Question;
        }
        return EtatAccueil::AttentePartenaire;
    }

    // Statut du défi que le joueur a envoyé aujourd'hui, une fois révélé à son partenaire ; null avant (C1 états 5 et 6). Lecture seule.
    public function statutDefiEnvoye(Joueur $joueur, DateTimeImmutable $maintenant): ?StatutMission
    {
        if ($joueur->duoId === null) {
            return null;
        }
        [, $envoyee] = $this->missions->trouverParJoueurEtJour($joueur->duoId, $joueur->id, $this->enHeureDeParis($maintenant));
        return $envoyee?->dateRevelation !== null ? $envoyee->statut : null;
    }

    // Mission de la carte du jour de C1 : celle que le joueur a envoyée à l'état 4, celle qu'il a reçue une fois découverte sur C3 (état 6 et sa variante réalisé).
    // Null aux autres états : l'état 5 annonce le défi sans le dévoiler (doc technique § 3.4). Lecture seule, la découverte n'est pas posée.
    public function missionDuJour(Joueur $joueur, EtatAccueil $etat, DateTimeImmutable $maintenant): ?Mission
    {
        $role = match ($etat) {
            EtatAccueil::DefiEnCours, EtatAccueil::DefiRealise => 0,
            EtatAccueil::DefiEnvoye => 1,
            default => null,
        };
        // Ces trois états supposent un duo ; le test du duo garde la lecture sûre si l'état reçu ne vient pas d'etatAccueil.
        if ($role === null || $joueur->duoId === null) {
            return null;
        }
        return $this->missions->trouverParJoueurEtJour($joueur->duoId, $joueur->id, $this->enHeureDeParis($maintenant))[$role];
    }

    // La journée se lit à Paris quel que soit le fuseau de l'instant reçu : le service ne dépend pas du fuseau par défaut posé par l'amorce.
    // Publique : TirageService date ses tirages et ses missions de la même journée, par l'instance qu'il reçoit ; statique pour MissionService, qui n'a besoin que d'elle.
    public static function enHeureDeParis(DateTimeImmutable $maintenant): DateTimeImmutable
    {
        return $maintenant->setTimezone(new DateTimeZone('Europe/Paris'));
    }
}
