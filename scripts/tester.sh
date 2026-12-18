#!/usr/bin/env bash
# Lance PHPUnit en local (doc technique § 6.4) : prépare ce qui manque et dit clairement ce qui bloque. Usage : bash scripts/tester.sh [options de phpunit]

cd "$(git rev-parse --show-toplevel)" || exit 1

# 1. config.php n'est pas versionné : un worktree neuf reprend celui du dossier principal du dépôt.
#    La clé des tentatives (#111) se contrôle dans le fichier du dossier principal avant toute copie : une copie sans clé bloquerait le worktree.
principal=$(git worktree list --porcelain | sed -n '1s/^worktree //p')
cle_presente() { php -r 'require $argv[1]; exit(defined("CLE_SECRETE_TENTATIVES") && CLE_SECRETE_TENTATIVES !== "" ? 0 : 1);' "$1"; }
if [ ! -f "$principal/app/config/config.php" ]; then
    echo "ÉCHEC : $principal/app/config/config.php absent. Le copier depuis config.exemple.php et y mettre les identifiants de la base locale (§ 6.3)." >&2
    exit 1
fi
if ! cle_presente "$principal/app/config/config.php"; then
    echo "ÉCHEC : CLE_SECRETE_TENTATIVES absente ou vide dans $principal/app/config/config.php. La recopier de config.exemple.php avec une valeur tirée par : php -r \"echo bin2hex(random_bytes(32)), PHP_EOL;\"" >&2
    exit 1
fi
# Constantes de config.php et de config.exemple.php comparées par leur nom, jamais par leur valeur (rétro du lot Retouches) :
# une constante ajoutée à l'exemple et oubliée dans config.php (ou retirée de l'exemple et restée dans config.php, comme HORLOGE_DECALAGE) passait inaperçue.
# Simple avertissement. comm en ordre d'octets (LC_ALL=C), celui du sort() de PHP. Chaque fichier se charge dans son propre processus php : les deux définissent les mêmes noms, une seconde définition échouerait.
noms_constantes() { php -r 'require $argv[1]; $noms = array_keys(get_defined_constants(true)["user"] ?? []); sort($noms); echo implode("\n", $noms), "\n";' "$1"; }
noms_config=$(noms_constantes "$principal/app/config/config.php")
noms_exemple=$(noms_constantes app/config/config.exemple.php)
for nom in $(LC_ALL=C comm -23 <(printf '%s\n' "$noms_exemple") <(printf '%s\n' "$noms_config")); do
    echo "ATTENTION : $nom figure dans config.exemple.php mais pas dans $principal/app/config/config.php. L'y recopier (valeur à adapter)." >&2
done
for nom in $(LC_ALL=C comm -13 <(printf '%s\n' "$noms_exemple") <(printf '%s\n' "$noms_config")); do
    echo "ATTENTION : $nom figure dans $principal/app/config/config.php mais plus dans config.exemple.php. La retirer de config.php si plus rien ne la lit." >&2
done
if [ "$(git rev-parse --show-toplevel)" != "$principal" ]; then
    # Copie absente, ou antérieure à la clé : on reprend celle du dossier principal.
    if [ ! -f app/config/config.php ] || ! cle_presente app/config/config.php; then
        cp "$principal/app/config/config.php" app/config/config.php
        echo "config.php copié depuis $principal"
    fi
    # Base propre au worktree, posée aussitôt après la copie : aucune sortie du script ne laisse le worktree sur la base du dossier principal (§ 6.3).
    dossier=$(basename "$PWD")
    base="quest_love_$(printf '%s' "$dossier" | tr -c 'a-zA-Z0-9' '_' | cut -c1-50)"
    sed -i "s/^const BDD_NOM = .*/const BDD_NOM = '$base';/" app/config/config.php
fi

# Le graphe graphify n'est pas versionné non plus : un worktree neuf reprend celui du dossier principal (graphify update . le remet à jour).
if [ ! -d graphify-out ] && [ -d "$principal/graphify-out" ]; then
    cp -r "$principal/graphify-out" graphify-out
    echo "graphify-out copié depuis $principal"
fi

# Les skills et agents du projet sont lus dans le dossier principal, même depuis un worktree : s'il est en retard, /cloture-ticket est introuvable.
# Simple avertissement, les tests tournent quand même.
if [ "$(git rev-parse --show-toplevel)" != "$principal" ]; then
    for dossier in .claude/skills .claude/agents; do
        # Absent des deux côtés : rien à comparer (diff sortirait en erreur).
        [ -d "$dossier" ] || [ -d "$principal/$dossier" ] || continue
        if ! diff -rq "$dossier" "$principal/$dossier" > /dev/null 2>&1; then
            echo "ATTENTION : $dossier diffère du dossier principal ($principal). Le mettre à jour (git pull sur main), sinon l'agent ne voit pas les skills du projet." >&2
        fi
    done
fi

# 2. phpunit.phar vit hors du dépôt (§ 6.4) : variable PHPUNIT_PHAR, sinon ~/outils/phpunit.phar, sinon une commande phpunit du PATH.
[ -z "${PHPUNIT_PHAR:-}" ] && [ -f "$HOME/outils/phpunit.phar" ] && PHPUNIT_PHAR="$HOME/outils/phpunit.phar"
if [ -n "${PHPUNIT_PHAR:-}" ] && [ -f "$PHPUNIT_PHAR" ]; then
    lancer=(php "$PHPUNIT_PHAR")
elif command -v phpunit > /dev/null; then
    lancer=(phpunit)
else
    echo "ÉCHEC : phpunit.phar introuvable. Définir PHPUNIT_PHAR avec son chemin complet, par exemple export PHPUNIT_PHAR=/c/Users/moi/outils/phpunit.phar" >&2
    exit 1
fi

# 3. Le serveur MySQL doit répondre, sinon l'amorce des tests échoue sur une trace PDO peu lisible.
#    Sous WAMP, le service wampmysqld64 est démarré au besoin (le compte du poste en a le droit sans être administrateur).
joindre_serveur() {
    php -r 'require "app/config/config.php"; try { new PDO("mysql:host=" . BDD_HOTE, BDD_UTILISATEUR, BDD_MOT_DE_PASSE); } catch (PDOException $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }'
}
if ! joindre_serveur 2> /dev/null && command -v powershell.exe > /dev/null; then
    echo "MySQL ne répond pas : démarrage du service wampmysqld64."
    powershell.exe -NoProfile -Command 'Start-Service wampmysqld64'
    for _ in 1 2 3 4 5 6 7 8 9 10; do joindre_serveur 2> /dev/null && break; sleep 1; done
fi
if ! joindre_serveur; then
    echo "ÉCHEC : le serveur MySQL ne répond pas (message ci-dessus). Démarrer MySQL (WAMP) et vérifier app/config/config.php." >&2
    exit 1
fi

# 4. Un worktree teste sur sa propre base (nommée à l'étape 1), pour que deux worktrees testés en même temps ne vident pas la base l'un de l'autre (§ 6.3).
#    Le dossier principal garde la base de config.php, celle de l'application servie.
# TODO(simplif): la base d'un worktree supprimé reste sur le serveur, à effacer à la main (DROP DATABASE) ; nettoyage automatique si elles s'accumulent.
if [ "$(git rev-parse --show-toplevel)" != "$principal" ]; then
    php -r 'require "app/config/config.php"; (new PDO("mysql:host=" . BDD_HOTE, BDD_UTILISATEUR, BDD_MOT_DE_PASSE))->exec("CREATE DATABASE IF NOT EXISTS `" . BDD_NOM . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");' || exit 1
    echo "Base de test du worktree : $base"
fi

# 5. Les tests vident la base : elle est rechargée ensuite, pour que le jeu de démonstration reste servi (§ 6.3).
"${lancer[@]}" "$@"
statut=$?
php sql/reinitialiser.php > /dev/null || echo "ÉCHEC : base non rechargée après les tests (php sql/reinitialiser.php)." >&2
exit "$statut"
