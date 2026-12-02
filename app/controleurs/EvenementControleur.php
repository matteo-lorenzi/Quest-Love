<?php
// Contrôleur des événements — D1, D3, D5 (écran evenement) — parcours 2 (journée de jeu) — lot 1 — B.

class EvenementControleur
{
    // Le routeur passe la connexion et l'heure ; le contrôleur construit lui-même ses dépôts et services (ADR-0001).
    public function __construct(private PDO $pdo, private DateTimeImmutable $maintenant) {}

    // GET : dépile un événement de la file de session et l'affiche, comme un message lu une seule fois (§ 2.4).
    // Tant que la file n'est pas vide, le routeur ramène ici quel que soit l'écran visé par l'action.
    // File vide (adresse ouverte à la main, onglet rechargé) : l'écran de l'étape d'accès du joueur.
    public function afficher(): void
    {
        $file = $_SESSION['evenements'] ?? [];
        $valeur = array_shift($file);
        $_SESSION['evenements'] = $file;
        $evenement = is_string($valeur) ? Evenement::tryFrom($valeur) : null;
        if ($evenement === null) {
            $joueur = Routeur::joueurConnecte($this->pdo);
            Routeur::rediriger(Routeur::ecranDeLEtape(AppairageService::construire($this->pdo)->etapeAcces($joueur)));
        }
        // Variante du bloc (trames, bloc-evenement), titre, texte, écran de l'action et son libellé. D3 : le joueur est sans duo, l'action mène à la salle d'attente.
        [$variante, $titre, $texte, $ecranAction, $libelleAction] = match ($evenement) {
            Evenement::DuoDissous => [
                'dissous',
                'Duo dissous',
                '[TEXTE À RÉDIGER : ton partenaire a quitté le duo ; tu repars à ' . Joueur::PV_DEPART . ' PV et peux former un nouveau duo]',
                'salle-attente',
                '[TEXTE À RÉDIGER : trouver un nouveau partenaire]',
            ],
            // D1 : la pénalité vient de PointsDeVieService::PENALITE, seule définition. La variante ne parle pas de mensonge : le défi n'a jamais été ouvert (spec #61, récit 3).
            Evenement::DefiExpire => [
                'expire',
                'Défi expiré',
                '[TEXTE À RÉDIGER : ton défi n\'a pas été réalisé avant minuit ; tu perds ' . PointsDeVieService::PENALITE . ' PV]',
                'accueil',
                '[TEXTE À RÉDIGER : revenir à l\'accueil]',
            ],
            Evenement::DefiExpireJamaisDecouvert => [
                'expire',
                'Défi expiré',
                '[TEXTE À RÉDIGER : ton défi n\'a jamais été ouvert avant minuit ; tu perds ' . PointsDeVieService::PENALITE . ' PV]',
                'accueil',
                '[TEXTE À RÉDIGER : revenir à l\'accueil]',
            ],
            // D5 : toujours après le D1 qui l'a causé ; le capital est déjà revenu à Joueur::PV_DEPART.
            Evenement::PassageAZero => [
                'zero',
                'Plus de points de vie',
                '[TEXTE À RÉDIGER : tu es tombé à 0 PV ; ton compteur repart à ' . Joueur::PV_DEPART . ']',
                'accueil',
                '[TEXTE À RÉDIGER : revenir à l\'accueil]',
            ],
        };
        $d1 = $evenement === Evenement::DefiExpire || $evenement === Evenement::DefiExpireJamaisDecouvert;
        // Jauge de D1 et D5 : les PV actuels du joueur. Choix d'affichage, pas une règle du jeu : un D1 suivi de son D5 montre la chute à zéro, le capital étant déjà remonté (D5).
        $pv = null;
        if ($evenement !== Evenement::DuoDissous) {
            $pv = $d1 && ($file[0] ?? null) === Evenement::PassageAZero->value ? 0 : Routeur::joueurConnecte($this->pdo)->pv;
        }
        // TODO(simplif): l'étiquette datée de D1 donne le moment de l'affichage, la file de session ne garde pas celui de l'expiration ; à revoir si la file porte sa date.
        $etiquette = $d1 ? JourneeService::enHeureDeParis($this->maintenant)->format('d/m — H \h i') : null;
        Vue::rendre('d-evenement', $titre, [
            'variante' => $variante,
            'pv' => $pv,
            'etiquette' => $etiquette,
            'texte' => $texte,
            'ecranAction' => $ecranAction,
            'libelleAction' => $libelleAction,
        ]);
    }
}
