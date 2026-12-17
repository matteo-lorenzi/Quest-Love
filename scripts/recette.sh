#!/usr/bin/env bash
# Recette dans le navigateur des cadres du lot 1 et de G2 (lot Retouches) (cadrage § 9 : contrastes, cibles de 44 px, 200 %, focus) — lancée par la CI, et en local : bash scripts/recette.sh
# Prérequis : base prête (bash scripts/tester.sh), Node, Chrome sur le poste. Captures et écarts dans recette-sortie/.

cd "$(git rev-parse --show-toplevel)" || exit 1

# Un serveur déjà lancé garderait son horloge : la recette a besoin de la sienne.
if [ -f .servir ] && kill -0 "$(sed -n 1p .servir)" 2> /dev/null; then
    echo "Un serveur tourne déjà (bash scripts/servir.sh arret, puis relancer)." >&2
    exit 1
fi

if [ ! -d scripts/recette/node_modules ]; then
    npm ci --prefix scripts/recette --silent || exit 1
fi

rm -rf recette-sortie
echec=0
trap 'bash scripts/servir.sh arret > /dev/null' EXIT

# Deux passages à heure fixe du jour du rechargement (doc technique § 3.8) : la journée de jeu en dépend, pas l'heure de la CI.
# Un troisième, horloge de démonstration active (servir.sh --demo), pour G2, fermée sous une heure fixe.
# Base rechargée avant chacun : une connexion consomme l'état de démonstration.
for passage in "matin --decalage 09:00" "apres-midi --decalage 14:00" "demonstration --demo"; do
    set -- $passage
    php sql/reinitialiser.php > /dev/null || exit 1
    bash scripts/servir.sh "${@:2}" > /dev/null || exit 1
    node scripts/recette/recette.js "http://localhost:$(sed -n 2p .servir)/index.php" "$1" recette-sortie || echec=1
    bash scripts/servir.sh arret > /dev/null
done

exit $echec
