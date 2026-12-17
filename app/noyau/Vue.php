<?php
// Rendu des vues, échappement de sortie, longueur visible des textes et format des durées — tous écrans — lot 1 — commun.

class Vue
{
    // Heure du jeu quand elle n'est pas l'heure réelle (démonstration, § 3.8), posée par public/index.php ; null sinon.
    private static ?DateTimeImmutable $heureSimulee = null;
    // Vrai quand l'heure vient de la démonstration réglable par G2 : la mention du pied mène alors à G2. Faux pour le réglage local des scripts.
    private static bool $horlogeReglable = false;

    public static function signalerHeureSimulee(DateTimeImmutable $maintenant, bool $reglable = false): void
    {
        self::$heureSimulee = $maintenant;
        self::$horlogeReglable = $reglable;
    }

    public static function rendre(string $vue, string $titre, array $donnees = []): void
    {
        // Chaque vue dispose du jeton pour ses formulaires, sans appeler Securite elle-même.
        $jeton = Securite::jeton();
        // Le pied de page la lit pour la mention d'horloge de démonstration, en texte au format de G2.
        $heureSimulee = self::$heureSimulee === null ? null : jourEtHeure(self::$heureSimulee);
        $horlogeReglable = self::$horlogeReglable;
        // EXTR_SKIP : une donnée ne peut pas écraser $vue, $titre, $jeton, $heureSimulee ou $horlogeReglable.
        extract($donnees, EXTR_SKIP);
        $dossier = dirname(__DIR__) . '/vues';
        // Tampon de sortie : une exception en plein rendu n'a rien envoyé, le gestionnaire d'amorce.php (ou le catch d'ErreurHttp de index.php) vide ce tampon et pose encore le code d'erreur.
        ob_start();
        require "$dossier/gabarits/entete.php";
        require "$dossier/ecrans/$vue.php";
        require "$dossier/gabarits/pied.php";
    }

    // Ferme tous les tampons ouverts (celui de rendre, celui de php.ini) : une page d'erreur s'affiche seule, sans morceau de la page interrompue.
    public static function viderTampons(): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }
}

// Seule fonction d'échappement de l'application : tout texte libre passe par elle à la sortie (doc technique § 2.4).
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Nombre de caractères que voit le joueur, pour la classe texte-ajuste (doc technique § 4.5) : un émoji composé compte pour un.
// Affichage seulement : la borne du pseudo reste comptée en points de code après NFC (cadrage § 6.6).
// Repli sur les points de code si l'extension intl manque (non vérifiée sur Azrael) ou si le texte n'est pas de l'UTF-8 valide (grapheme_strlen rend alors false ou null).
function longueurVisible(string $texte): int
{
    $graphemes = function_exists('grapheme_strlen') ? grapheme_strlen($texte) : null;
    return is_int($graphemes) ? $graphemes : mb_strlen($texte, 'UTF-8');
}

// Longueur visible du mot le plus long, pour un titre de plusieurs mots en texte-ajuste (spec #160) : la ligne se coupe aux espaces et après un trait d'union,
// c'est donc ce mot qui doit tenir sur une ligne pour qu'aucun mot ne soit cassé en plein milieu. L'espace insécable (typographie française avant « ! ») ne coupe pas la ligne : pas de \s.
function longueurMot(string $texte): int
{
    $mots = preg_split('/[ \t\r\n]+|(?<=-)/u', $texte, -1, PREG_SPLIT_NO_EMPTY) ?: [$texte];
    return max(array_map('longueurVisible', $mots));
}

// Jour et heure en « jeudi 17/12 à 23 h 59 », en heure de Paris : le seul format de l'heure simulée, pour la mention du pied de page et G2 (§ 3.8).
// Jours de la semaine par format('N'), du lundi (1) au dimanche (7) : il ne dépend pas de la langue du serveur.
function jourEtHeure(DateTimeImmutable $heure): string
{
    $jours = [1 => 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
    $aParis = JourneeService::enHeureDeParis($heure);
    return $jours[(int) $aParis->format('N')] . $aParis->format(' d/m à G \h i');
}

// Durée restante en « 2 h 05 » (C2, C3), à la minute supérieure : 30 s restantes ne s'affichent pas « 0 h 00 ». Même arrondi dans echeance.js.
function heuresMinutes(int $secondes): string
{
    $minutes = intdiv($secondes + 59, 60);
    return sprintf('%d h %02d', intdiv($minutes, 60), $minutes % 60);
}
