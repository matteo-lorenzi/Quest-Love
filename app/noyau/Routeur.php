<?php
// Routeur — tous écrans — lot 1 — commun. Annoté étape par étape avec les numéros du doc technique § 2.2 (§ 2.4).

class Routeur
{
    // Table de routage : écran => [contrôleur, méthode en GET, méthode en POST, accès].
    // null : l'écran n'accepte pas cette méthode HTTP. Accès : un NiveauAcces (Public, Connecte, Duo, ou Jeu : en duo, onboarding terminé par les deux).
    // Elle grandit ticket par ticket, chaque écran arrivant avec son contrôleur ; liste cible au § 2.3. Publique pour que les tests lisent l'entrée d'un écran.
    public const ECRANS = [
        'bienvenue' => ['BienvenueControleur', 'afficher', null, NiveauAcces::Public],
        'inscription' => ['InscriptionControleur', 'afficher', 'inscrire', NiveauAcces::Public],
        'connexion' => ['ConnexionControleur', 'afficher', 'connecter', NiveauAcces::Public],
        'legal' => ['LegalControleur', 'afficher', null, NiveauAcces::Public],
        'deconnexion' => ['ConnexionControleur', null, 'deconnecter', NiveauAcces::Connecte],
        'salle-attente' => ['SalleAttenteControleur', 'afficher', 'traiter', NiveauAcces::Connecte],
        'onboarding' => ['OnboardingControleur', 'afficher', 'terminer', NiveauAcces::Duo],
        // Accès Duo, donc sans le verrou du jeu : un joueur dont le partenaire n'a pas fini l'onboarding doit pouvoir sortir (cadrage § 8.5).
        'quitter-duo' => ['QuitterDuoControleur', 'afficher', 'dissoudre', NiveauAcces::Duo],
        'regles' => ['ReglesControleur', 'afficher', null, NiveauAcces::Connecte],
        // Accès Connecté, hors verrou du jeu : le profil reste ouvert sans duo et pendant l'onboarding (cadrage § 8.5, § 3.6).
        'profil' => ['ProfilControleur', 'afficher', null, NiveauAcces::Connecte],
        // Accès Connecté, hors verrou du jeu : le lien figure dans les trois variantes de F1, y compris sans duo et pendant l'onboarding (cadrage § 8.5).
        'supprimer-compte' => ['SupprimerCompteControleur', 'afficher', 'supprimer', NiveauAcces::Connecte],
        'accueil' => ['AccueilControleur', 'afficher', 'repondre', NiveauAcces::Jeu],
        'tirage' => ['TirageControleur', 'afficher', 'choisir', NiveauAcces::Jeu],
        'defi-recu' => ['DefiRecuControleur', 'afficher', 'valider', NiveauAcces::Jeu],
        // Accès Connecté, hors verrou du jeu : D3 s'adresse à un joueur que la dissolution a laissé sans duo (§ 3.6).
        'evenement' => ['EvenementControleur', 'afficher', null, NiveauAcces::Connecte],
        'erreur' => ['ErreurControleur', 'afficher', null, NiveauAcces::Public],
        // Accès Public : la démonstration se règle avant même que le duo existe (spec #165). N'existe que si config.php active la démonstration.
        'horloge' => ['HorlogeDemonstrationControleur', 'afficher', 'regler', NiveauAcces::Public],
    ];

    // Écrans qui n'existent que pendant une démonstration (§ 3.8) : désactivée, leur route répond comme un écran inconnu.
    private const ECRANS_DEMONSTRATION = ['horloge'];

    // Écran affiché quand l'URL n'en précise aucun.
    private const ECRAN_PAR_DEFAUT = 'bienvenue';

    // $demonstration : la configuration active l'horloge de démonstration, décidé une fois par index.php.
    // $reelle : heure réelle de la même lecture, quand $maintenant est une heure simulée (§ 3.8) ; null : $maintenant est l'heure réelle.
    public static function traiter(PDO $pdo, DateTimeImmutable $maintenant, bool $demonstration = false, ?DateTimeImmutable $reelle = null): void
    {
        // Étape 2 — résolution de l'écran.
        // On lit ?ecran= ; un écran absent de la table affiche G1 (404), sans rien exécuter d'autre.
        // G2 aussi quand la démonstration est désactivée : personne ne peut alors déplacer l'heure du jeu.
        $ecran = $_GET['ecran'] ?? self::ECRAN_PAR_DEFAUT;
        if (!is_string($ecran) || !isset(self::ECRANS[$ecran]) || (!$demonstration && in_array($ecran, self::ECRANS_DEMONSTRATION, true))) {
            self::erreur(404);
        }
        [$classe, $methodeGet, $methodePost, $acces] = self::ECRANS[$ecran];
        // Étape 2 (suite) — session inactive depuis plus de 2 h : elle est vidée avant le calcul de $connecte, donc l'étape 5 renvoie vers A3.
        // L'inactivité se mesure en heure réelle : un réglage de G2 qui avance l'heure du jeu de 20 h ne déconnecte pas les joueurs de la démonstration.
        Securite::expirerSiInactive(($reelle ?? $maintenant)->getTimestamp());
        $connecte = isset($_SESSION['joueur_id']);

        // Étape 3 — rattrapage.
        // Pour un joueur connecté, RattrapageService rejoue les échéances manquées depuis sa dernière visite.
        // Il passe avant toute sortie, pour qu'une redirection reste possible.
        // Les événements qu'il rend s'ajoutent à la file de session, en valeurs d'énumération : la session ne porte jamais l'état de jeu (§ 3.6).
        if ($connecte) {
            $evenements = RattrapageService::construire($pdo)->rattraper(self::joueurConnecte($pdo), $maintenant);
            foreach ($evenements as $evenement) {
                $_SESSION['evenements'][] = $evenement->value;
            }
        }

        // Étape 4 — file d'événements.
        // Tant que le rattrapage a laissé des événements à montrer, tout écran cède la place à l'écran evenement.
        if ($connecte && !empty($_SESSION['evenements']) && $ecran !== 'evenement') {
            self::rediriger('evenement');
        }

        // Étape 5 — préconditions d'accès (§ 3.6).
        // La décision est dans redirectionAcces(), sans base ni session. Le duo est relu en base à chaque requête :
        // une dissolution par le partenaire prend effet aussitôt.
        $etape = null;
        if ($connecte && ($acces === NiveauAcces::Duo || $acces === NiveauAcces::Jeu)) {
            $etape = AppairageService::construire($pdo)->etapeAcces(self::joueurConnecte($pdo));
        }
        $redirection = self::redirectionAcces($acces, $connecte, $etape);
        if ($redirection !== null) {
            self::rediriger($redirection);
        }

        // Étape 6 — CSRF, puis appel du contrôleur.
        // Toute écriture passe par POST, donc tout POST doit porter le jeton de la session ; sinon G1 (403).
        $methodeHttp = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($methodeHttp === 'POST' && !Securite::verifier($_POST['jeton'] ?? null)) {
            self::erreur(403);
        }
        // Un écran qui n'accepte pas la méthode reçue (GET sur deconnexion, par exemple) affiche G1 (405).
        $methode = $methodeHttp === 'POST' ? $methodePost : $methodeGet;
        if ($methode === null) {
            self::erreur(405);
        }
        // Le routeur ne passe que la connexion et l'heure : le contrôleur construit lui-même ses dépôts et services (ADR-0001).
        (new $classe($pdo, $maintenant))->$methode();
        // Étape 6 (suite) — redirection après écriture (§ 2.4) : une méthode POST finit par rediriger(), qui lève Redirection et ne rend pas la main.
        // Arriver ici est un bogue : il part au journal et G1 (500) s'affiche ; scripts/verifier.sh le cherche aussi avant la CI.
        if ($methodeHttp === 'POST') {
            throw new LogicException("$classe::$methode n'a pas redirigé après un POST (doc technique § 2.4).");
        }
    }

    // Ne rend jamais la main, mais par exception : index.php l'attrape, envoie l'en-tête Location et termine (ADR-0004).
    // Un test de contrôleur peut ainsi attendre la Redirection et lire l'état laissé avant elle.
    public static function rediriger(string $ecran): never
    {
        throw new Redirection($ecran);
    }

    // Le joueur de la session, relu en base : l'unique lecture du joueur connecté, pour le routeur et tous les contrôleurs.
    // Un compte supprimé entre-temps vide la session et ramène à la connexion.
    public static function joueurConnecte(PDO $pdo): Joueur
    {
        $joueur = AppairageService::construire($pdo)->joueur($_SESSION['joueur_id']);
        if ($joueur === null) {
            $_SESSION = [];
            self::rediriger('connexion');
        }
        return $joueur;
    }

    // Écran qui correspond à l'étape d'accès : la règle unique appliquée par le routeur, A3 et B1 (§ 3.6).
    public static function ecranDeLEtape(EtapeAcces $etape): string
    {
        return match ($etape) {
            EtapeAcces::SansDuo => 'salle-attente',
            EtapeAcces::OnboardingAFaire, EtapeAcces::Attente => 'onboarding',
            EtapeAcces::AccesAuJeu => 'accueil',
        };
    }

    // Décision de l'étape 5, sans base ni session : l'écran où renvoyer, ou null si l'accès est permis.
    // $etape : étape d'accès du joueur, nulle tant qu'elle n'a pas été lue (accès public, ou visiteur non connecté).
    public static function redirectionAcces(NiveauAcces $acces, bool $connecte, ?EtapeAcces $etape): ?string
    {
        if ($acces === NiveauAcces::Public) {
            return null;
        }
        // Un écran réservé aux joueurs connectés renvoie les visiteurs vers la connexion (A3).
        if (!$connecte) {
            return 'connexion';
        }
        // Un écran réservé aux duos renvoie le joueur sans duo vers la salle d'attente (B1).
        if (($acces === NiveauAcces::Duo || $acces === NiveauAcces::Jeu) && ($etape === null || $etape === EtapeAcces::SansDuo)) {
            return 'salle-attente';
        }
        // Un écran de jeu exige en plus que les deux joueurs aient fini l'onboarding, quel que soit le chemin d'arrivée (§ 3.6).
        if ($acces === NiveauAcces::Jeu && $etape !== EtapeAcces::AccesAuJeu) {
            return 'onboarding';
        }
        return null;
    }

    // never, comme rediriger() : après G1, plus rien ne doit s'exécuter. index.php attrape l'exception et affiche G1 (ADR-0004).
    private static function erreur(int $code): never
    {
        throw new ErreurHttp($code);
    }
}
