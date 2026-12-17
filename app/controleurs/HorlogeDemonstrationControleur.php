<?php
// Contrôleur de l'horloge de démonstration — G2 — parcours de démonstration (soutenance) — Retouches — commun. N'existe que si la configuration active la démonstration (Routeur).

class HorlogeDemonstrationControleur
{
    // Clés de session qui disent au GET suivant ce qu'a donné le dernier réglage ; lues une seule fois.
    private const REGLEE = 'horloge_reglee';
    private const REFUS = 'horloge_refusee';

    // Jours de la semaine, du lundi (1) au dimanche (7) : format('N') ne dépend pas de la langue du serveur.
    private const JOURS = [1 => 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];

    // Le routeur passe la connexion et l'heure du jeu ; le contrôleur construit lui-même son service (ADR-0001).
    public function __construct(private PDO $pdo, private DateTimeImmutable $maintenant) {}

    // GET : l'heure simulée courante en texte calculé par le serveur, la confirmation ou le refus du dernier réglage, les trois boutons.
    public function afficher(): void
    {
        $reglee = isset($_SESSION[self::REGLEE]);
        $refus = isset($_SESSION[self::REFUS]);
        unset($_SESSION[self::REGLEE], $_SESSION[self::REFUS]);
        Vue::rendre('g2-horloge-demonstration', 'Horloge de démonstration', [
            'heure' => self::texte($this->maintenant),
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
        HorlogeDemonstrationService::construire($this->pdo)->regler($moment, $this->maintenant);
        // Le GET suivant relit l'heure du jeu, déjà avancée : c'est elle que la confirmation montre.
        $_SESSION[self::REGLEE] = true;
        Routeur::rediriger('horloge');
    }

    // « jeudi 17/12 à 23 h 59 », en heure de Paris.
    public static function texte(DateTimeImmutable $heure): string
    {
        $aParis = JourneeService::enHeureDeParis($heure);
        return self::JOURS[(int) $aParis->format('N')] . $aParis->format(' d/m à G \h i');
    }
}
