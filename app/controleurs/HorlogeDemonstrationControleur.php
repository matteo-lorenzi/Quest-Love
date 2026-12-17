<?php
// Contrôleur de l'horloge de démonstration — G2 — parcours de démonstration (soutenance) — Retouches — commun. N'existe que si la configuration active la démonstration (Routeur).

class HorlogeDemonstrationControleur
{
    // Clés de session qui disent au GET suivant ce qu'a donné le dernier réglage ; lues une seule fois.
    private const REGLEE = 'horloge_reglee';
    private const REFUS = 'horloge_refusee';

    // Le routeur passe la connexion, l'heure du jeu et l'heure réelle ; le contrôleur construit lui-même son service (ADR-0001).
    public function __construct(private PDO $pdo, private DateTimeImmutable $maintenant, private DateTimeImmutable $reelle) {}

    // GET : l'heure simulée courante en texte calculé par le serveur (format du pied de page), la confirmation ou le refus du dernier réglage, les trois boutons.
    public function afficher(): void
    {
        $reglee = isset($_SESSION[self::REGLEE]);
        $refus = isset($_SESSION[self::REFUS]);
        unset($_SESSION[self::REGLEE], $_SESSION[self::REFUS]);
        Vue::rendre('g2-horloge-demonstration', 'Horloge de démonstration', [
            'heure' => jourEtHeure($this->maintenant),
            'reglee' => $reglee,
            'refus' => $refus,
            'moments' => [
                MomentDemonstration::Midi->value => '11 h 59',
                MomentDemonstration::Minuit->value => '23 h 59',
                MomentDemonstration::Lendemain->value => 'Lendemain 9 h',
            ],
        ]);
    }

    // POST : le jeton CSRF a déjà été vérifié par le routeur. Seuls les trois moments sont acceptés, jamais une heure saisie (spec #165).
    public function regler(): void
    {
        $moment = MomentDemonstration::lire($_POST['moment'] ?? null);
        if ($moment === null) {
            $_SESSION[self::REFUS] = true;
            Routeur::rediriger('horloge');
        }
        HorlogeDemonstrationService::construire($this->pdo)->regler($moment, $this->reelle);
        // Le GET suivant relit l'heure du jeu, déjà avancée : c'est elle que la confirmation montre.
        $_SESSION[self::REGLEE] = true;
        Routeur::rediriger('horloge');
    }
}
