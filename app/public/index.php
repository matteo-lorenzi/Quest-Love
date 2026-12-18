<?php
// Contrôleur frontal — tous écrans — lot 1 — commun. Seul fichier joignable par URL ; annoté étape par étape avec les numéros du doc technique § 2.2.

// Étape 1 — amorce.
// Chargement automatique des classes, fuseau Europe/Paris, session, connexion à la base ($pdo) et jeton CSRF.
require __DIR__ . '/../noyau/amorce.php';

// Étape 1 (suite) — lecture unique de l'heure.
// C'est la seule lecture de l'horloge de l'application : routeur, contrôleurs et services reçoivent $maintenant.
// Ainsi midi, minuit et le changement d'heure se testent en passant l'heure voulue, sans attendre (§ 3.8).
$maintenant = new DateTimeImmutable('now');

// Heure de démonstration : elle permet de montrer en direct la bascule de 12 h ou l'expiration de minuit, jamais réglée par le navigateur ni par l'URL.
// Deux sources, la première l'emporte :
// - HORLOGE_SERVEUR_LOCAL, posée par scripts/servir.sh pour la recette et la vérification d'un écran en local, jamais présente sur Azrael ;
// - l'écart enregistré en base (G2), lu seulement si config.php active la démonstration. Absente d'un config.php antérieur, la constante vaut désactivée.
//   En local, scripts/servir.sh --demo l'active pour son seul serveur par HORLOGE_DEMONSTRATION_LOCALE, sans toucher à config.php.
// Le pied de page signale alors l'heure simulée, pour qu'une démonstration ne soit jamais confondue avec l'heure réelle.
// $demonstration ouvre G2 au routeur : seulement quand l'écart en base fait l'heure du jeu, jamais sous le réglage local, qui l'ignore.
// $reelle garde l'heure réelle de cette même lecture : l'inactivité de la session se mesure en heure réelle (routeur, étape 2) et G2 règle l'écart à partir d'elle.
$demonstration = false;
$reelle = $maintenant;
if (defined('HORLOGE_SERVEUR_LOCAL')) {
    $maintenant = $maintenant->modify(HORLOGE_SERVEUR_LOCAL)
        ?: throw new RuntimeException('HORLOGE_SERVEUR_LOCAL invalide (scripts/servir.sh --decalage).');
    Vue::signalerHeureSimulee($maintenant);
} elseif (defined('HORLOGE_DEMONSTRATION_LOCALE') || (defined('HORLOGE_DEMONSTRATION') && HORLOGE_DEMONSTRATION === true)) {
    $maintenant = HorlogeDemonstrationService::construire($pdo)->heureDuJeu($maintenant);
    $demonstration = true;
    Vue::signalerHeureSimulee($maintenant, true);
}

// Étapes 2 à 6 — le routeur résout l'écran, contrôle l'accès, vérifie le jeton et appelle le contrôleur.
// Une redirection ou une erreur HTTP sort du routeur par exception (ADR-0004) : ce fichier les attrape, répond, puis termine.
// C'est le seul exit du cycle d'une requête. Seules ces deux exceptions sont attrapées ici : toute autre va au gestionnaire d'amorce.php (G1 en 500).
try {
    Routeur::traiter($pdo, $maintenant, $reelle, $demonstration);
} catch (Redirection $redirection) {
    header('Location: index.php?ecran=' . urlencode($redirection->ecran));
    exit;
} catch (ErreurHttp $erreur) {
    // Une erreur HTTP levée en plein rendu laisse ouvert le tampon de Vue::rendre : on le vide, pour que G1 s'affiche seule.
    Vue::viderTampons();
    (new ErreurControleur())->afficher($erreur->statut);
    exit;
}
