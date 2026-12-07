<?php
// Vue d'inscription — A2 — lot 1 — A.
// Reçoit d'InscriptionControleur : $identifiant et $pseudo (saisie à reprendre, jamais le mot de passe), $erreurs (champ => cas d'ErreurInscription) et $attente (heure de réessai si le plafond d'inscriptions est atteint, sinon null).
// Les cas viennent de CompteService::inscrire() ; les textes sont à relire en S6 avec les autres textes d'interface.

$longueurMin = CompteService::IDENTIFIANT_MIN;
$messages = [
    'identifiant' => [
        ErreurInscription::Longueur->name => "L'identifiant doit faire de $longueurMin à " . CompteService::IDENTIFIANT_MAX . ' caractères.',
        ErreurInscription::Caracteres->name => "L'identifiant ne peut contenir que des lettres, des chiffres, des tirets, des tirets bas et des points, sans espace.",
        ErreurInscription::Pris->name => 'Cet identifiant est déjà pris, les majuscules et les accents ne changent rien. Choisis-en un autre.',
        ErreurInscription::Encodage->name => "L'identifiant contient des caractères non reconnus.",
    ],
    'pseudo' => [
        ErreurInscription::Vide->name => 'Saisis un pseudo.',
        ErreurInscription::Longueur->name => 'Le pseudo doit faire ' . CompteService::PSEUDO_MAX . ' caractères au plus.',
        ErreurInscription::Controle->name => 'Le pseudo contient un caractère non autorisé.',
        ErreurInscription::Encodage->name => 'Le pseudo contient des caractères non reconnus.',
    ],
    'mdp' => [
        ErreurInscription::Longueur->name => 'Le mot de passe doit faire de ' . CompteService::MDP_MIN . ' à ' . CompteService::MDP_MAX . ' caractères.',
        ErreurInscription::Majuscule->name => 'Ajoute au moins une majuscule.',
        ErreurInscription::Minuscule->name => 'Ajoute au moins une minuscule.',
        ErreurInscription::Chiffre->name => 'Ajoute au moins un chiffre.',
        ErreurInscription::Special->name => "Ajoute au moins un caractère spécial : ponctuation, symbole, ou une espace au milieu du mot de passe.",
        ErreurInscription::EspaceBord->name => 'Retire l\'espace au début ou à la fin du mot de passe.',
        ErreurInscription::Controle->name => 'Le mot de passe contient un caractère non autorisé, comme une tabulation ou un saut de ligne.',
        ErreurInscription::Courant->name => 'Ce mot de passe est trop courant. Choisis-en un moins prévisible.',
        ErreurInscription::ContientIdentifiant->name => 'Le mot de passe ne doit pas contenir ton identifiant.',
        ErreurInscription::ContientPseudo->name => 'Le mot de passe ne doit pas contenir ton pseudo.',
        ErreurInscription::Encodage->name => 'Le mot de passe contient des caractères non reconnus.',
    ],
];

// Une ligne courte sous chaque champ ; le détail des règles (cadrage § 6.6) n'est nommé que par les erreurs. L'identifiant garde « jamais montré » : c'est ce qui le distingue du pseudo.
$regles = [
    'identifiant' => "Pour te connecter. Jamais montré à ton partenaire. $longueurMin à " . CompteService::IDENTIFIANT_MAX . ' caractères, sans espace.',
    'pseudo' => 'Ce que ton partenaire verra : ton prénom ou un surnom.',
    // Le joueur est informé du refus des mots de passe courants (cadrage § 6.6) : cette ligne ne se replie jamais.
    'mdp' => 'Les mots de passe trop courants, ou qui contiennent ton identifiant ou ton pseudo, sont refusés.',
];

// Critères du mot de passe (glossaire), vérifiables en tapant : le reste des règles ne se vérifie qu'à l'envoi. La clé nomme le critère pour mot-de-passe.js, qui le coche.
$criteres = [
    'longueur' => CompteService::MDP_MIN . ' à ' . CompteService::MDP_MAX . ' caractères',
    'majuscule' => 'une majuscule',
    'minuscule' => 'une minuscule',
    'chiffre' => 'un chiffre',
    'special' => 'un caractère spécial',
];

$champs = ['identifiant' => 'Identifiant', 'pseudo' => 'Pseudo', 'mdp' => 'Mot de passe'];
?>
<?php // Sans flèche retour (décision du 07/12, cadrage § 16) : le lien alternatif mène à l'autre formulaire ; venu d'A1, le retour du navigateur y ramène. ?>
<header class="entete-ecran entete-ecran--sans-retour">
    <h1 class="entete-ecran__titre">Inscription</h1>
</header>
<main class="inscription">
    <?php if ($codeRecu !== null): ?>
        <!-- Le code d'un lien d'invitation : affiché tel que reçu, il n'est validé que si tu le valides en salle d'attente. -->
        <p class="invitation formulaire__invitation">Tu as reçu un code d'invitation : <strong><?= e($codeRecu) ?></strong>. Il sera prérempli dans la salle d'attente dès que tu seras connecté.</p>
    <?php endif ?>
    <?php if ($attente !== null): ?>
        <!-- Heure au format français, sans les secondes, comme en A3. -->
        <p class="inscription__erreur formulaire__erreur-generale zone-erreur zone-erreur--generale" id="erreur-general">Trop d'inscriptions depuis ta connexion. Par sécurité, tu pourras réessayer à <?= e($attente->format('G \h i')) ?>.</p>
    <?php endif ?>
    <form class="formulaire" method="post" action="index.php?ecran=inscription">
        <p class="formulaire__consigne">Tous les champs sont obligatoires.</p>
        <input type="hidden" name="jeton" value="<?= e($jeton) ?>">

        <?php foreach ($champs as $champ => $libelle): ?>
            <?php $codes = $erreurs[$champ] ?? [] ?>
            <div class="formulaire__champ champ">
                <label for="<?= $champ ?>"><?= $libelle ?></label>
                <?php if ($champ === 'mdp'): ?>
                    <?php // Seule indication au-dessus d'un champ : sur mobile, le clavier masque ce qui est sous le champ actif, au moment où les critères servent. ?>
                    <?php // Bornes de longueur lues par mot-de-passe.js : une seule source, les constantes du service. ?>
                    <ul class="formulaire__criteres" id="criteres-mdp" data-min="<?= CompteService::MDP_MIN ?>" data-max="<?= CompteService::MDP_MAX ?>">
                        <?php foreach ($criteres as $nom => $critere): ?>
                            <li class="formulaire__critere" data-critere="<?= $nom ?>"><?= e($critere) ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
                <?php // autocomplete : un gestionnaire de mots de passe propose et enregistre le compte (WCAG 1.3.5 et 3.3.8). ?>
                <input
                    id="<?= $champ ?>" name="<?= $champ ?>" required
                    <?php if ($champ === 'identifiant'): ?>
                        type="text" autocomplete="username" autocapitalize="off" spellcheck="false"
                        maxlength="<?= CompteService::IDENTIFIANT_MAX ?>" value="<?= e($identifiant) ?>"
                    <?php elseif ($champ === 'pseudo'): ?>
                        <?php // Pas de maxlength : il compte des unités UTF-16, donc coupe un pseudo d'émojis à 15 alors que le service accepte 30 caractères. ?>
                        type="text" autocomplete="nickname" value="<?= e($pseudo) ?>"
                    <?php else: ?>
                        <?php // Pas de maxlength : un collage trop long serait coupé en silence et le joueur enregistrerait un autre mot de passe que le sien. Le service signale la longueur. ?>
                        type="password" autocomplete="new-password"
                    <?php endif ?>
                    aria-describedby="<?= $champ === 'mdp' ? 'criteres-mdp ' : '' ?>regle-<?= $champ ?><?= $codes ? " erreur-$champ" : '' ?>"
                    <?php if ($codes): ?>aria-invalid="true"<?php endif ?>
                >
                <?php // La règle est décrite avant l'erreur : elle reste vraie quand l'erreur disparaît. ?>
                <p class="formulaire__regle" id="regle-<?= $champ ?>"><?= e($regles[$champ]) ?></p>
                <?php if ($codes): ?>
                    <ul class="formulaire__erreurs zone-erreur" id="erreur-<?= $champ ?>">
                        <?php foreach ($codes as $code): ?>
                            <?php // Lecture défensive : la session peut encore porter une chaîne au lieu d'un cas ; repli explicite quand le champ n'a pas de texte pour ce cas. ?>
                            <li class="formulaire__erreur"><?= e($messages[$champ][$code instanceof UnitEnum ? $code->name : (string) $code] ?? 'Ce champ est incorrect.') ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </div>
        <?php endforeach ?>

        <!-- Visible avant le bouton : sans adresse e-mail, rien ne permet de retrouver un compte (cadrage § 10). -->
        <p class="inscription__avertissement formulaire__avertissement">Sans adresse e-mail, un mot de passe oublié ne peut pas être récupéré : ton compte serait perdu.</p>

        <button class="bouton formulaire__action" type="submit">Créer mon compte</button>
        <!-- Mention sans case à cocher : créer le compte vaut acceptation (cadrage § 10). -->
        <p class="inscription__conditions formulaire__mention-conditions"><a href="index.php?ecran=legal&amp;page=conditions">[TEXTE À RÉDIGER : créer son compte vaut acceptation des conditions d'utilisation]</a></p>
    </form>

    <p class="inscription__connexion formulaire__lien-alternatif"><a href="index.php?ecran=connexion">Déjà un compte ? Se connecter</a></p>
</main>
<script src="scripts/mot-de-passe.js" defer></script>
