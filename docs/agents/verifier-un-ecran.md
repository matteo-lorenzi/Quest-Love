# Vérifier un écran dans le navigateur

Les tests ne couvrent que la couche modèle (doc technique § 6.4) : un écran livré se regarde dans le navigateur avant de rendre la main.

**Recette automatique d'abord** : `bash scripts/recette.sh` ouvre chaque cadre du lot 1 sur son compte de démonstration, à 390 px et à 200 %, et signale contraste, cible de moins de 44 px, débordement de la page, texte ajusté ou en police d'affiche qui déborde de sa boîte (ou abrégé par « … » à 390 px, ou qui casse un mot sur deux lignes sans être à sa taille plancher), focus invisible, ressource en échec (cadrage § 9). La CI la relance. Captures dans `recette-sortie/`. Un écran nouveau ou une variante nouvelle ajoute son scénario dans `SCENARIOS` de `scripts/recette/recette.js` : c'est la carte cadre → compte → adresse (paramètres `&code=`, `&confirmer=`, `&carte=` compris). Ce qui reste à l'œil : la comparaison avec la vitrine Figma, et le parcours ci-dessous pour une interaction que la recette ne joue pas.

1. `bash scripts/tester.sh` : il laisse la base rechargée avec le jeu de démonstration. Sinon, `php sql/reinitialiser.php`.
2. Servir l'application. Pour voir un autre moment de la journée (avant 12 h, après minuit) : `bash scripts/servir.sh --decalage '+14 hours'` (doc technique § 3.8), jamais en écrivant dans `config.php`. Dossier principal : `http://quest-love.local/` (WAMP). Worktree : `quest-love.local` sert le dossier principal, lancer `bash scripts/servir.sh` : il prend le premier port libre à partir de 8765 et affiche l'adresse. Lire le port affiché, pas celui du doc : une autre session peut tenir 8765, et ses pages passent pour les vôtres.
3. Choisir le compte dans `SCENARIOS` de `scripts/recette/recette.js` (le pourquoi de chaque groupe est en commentaire de `sql/demonstration.sql`). Mot de passe commun : `Quest-Love-demo-2026!`.
4. Ouvrir l'écran avec les outils du MCP `playwright` (navigation, lecture de la page), dans un contexte neuf par vérification (`browser.newContext()` via `browser_run_code`) : ses cookies restent isolés de ceux des autres sessions qui partagent le navigateur. Le jeton CSRF se lit sur `?ecran=connexion` ; les pages sans formulaire n'en ont pas.
5. Rendre compte de ce qui a été vu (écran, compte, variante). Une connexion consomme l'état de démonstration (un événement ne s'affiche qu'une fois) : recharger la base pour rejouer.
6. `bash scripts/servir.sh arret`, avant de rendre la main. Un serveur oublié verrouille le dossier du worktree : sa suppression est refusée sous Windows.

Pièges :
- Le MCP `playwright` lance Chrome : sur un poste sans Chrome, il échoue (« chrome.exe not found »). Installer Chrome plutôt que de changer de navigateur.
- « Browser is already in use » : une autre session tient le navigateur du MCP. Écrire un script Node dans le dossier temporaire et le lancer depuis `scripts/recette` avec `NODE_PATH=./node_modules node <script>` (`chromium.launch({ channel: 'chrome' })`, `newContext` avec `javaScriptEnabled` pour la vérification sans JavaScript).
- `servir.sh --decalage` règle l'horloge de ce seul serveur, avant l'écart en base de la démonstration (pied « horloge de démonstration active » et heure simulée) ; `echeance.js` recalcule le compte à rebours de C2 avec l'heure du navigateur, il ne reflète donc pas le décalage. Une heure fixe s'écrit aussi : `--decalage '09:00'` (c'est ce que fait la recette).
- Après une modification de `config.php`, attendre 2 s (`opcache.revalidate_freq`).
- Si `tester.sh` ne démarre pas MySQL (le service `wampmysqld64` échoue), lancer `mysqld` à la main depuis `C:\wamp64\bin\mysql\<version>` avec son `my.ini`, et l'arrêter à la fin comme le serveur web.
- `curl` n'atteint pas le serveur local depuis l'agent (exit 7) : pour un code de retour (405 d'un POST, par exemple), passer par playwright (`browser_evaluate` avec un `fetch`, ou `browser_network_requests`).
- Le premier rattrapage a lieu à la requête qui suit le POST de connexion (redirection vers l'accueil, puis `evenement`).
