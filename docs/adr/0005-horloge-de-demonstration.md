# L'horloge de démonstration se règle depuis l'écran G2, et le temps n'avance que vers l'avant

Pour montrer en soutenance la bascule de 12 h, l'expiration de minuit et le lendemain, l'heure du jeu se décalait par une constante écrite dans `config.php` : sur Azrael, il fallait réécrire ce fichier devant le jury à chaque moment à montrer. L'encadrant (retours du 17/12) a demandé un autre réglage que ce décalage écrit dans la configuration (spec #165).

Retenu : un réglage booléen `HORLOGE_DEMONSTRATION` active la démonstration, et l'écran public G2 déplace alors l'heure du jeu par trois boutons, « 11 h 59 », « 23 h 59 », « Lendemain 9 h ». Le serveur enregistre un écart avec l'heure réelle dans une table d'une ligne : l'heure simulée continue d'avancer, et elle est la même pour les deux téléphones du duo. Chaque bouton vise la prochaine occurrence du moment après l'heure simulée : **le temps n'avance que vers l'avant**. L'heure reste lue une seule fois par requête dans `index.php` (doc technique § 3.8).

La règle « aucune date ne provient du client » (cadrage § 6.3) est nuancée : aucune date ne provient d'un formulaire de jeu ; l'heure de démonstration se règle par G2, seulement si la configuration l'active, et seulement par trois moments fixes.

## Considered Options

- **Fuseau horaire réglable** (proposé par l'encadrant) : rejetée. Les fuseaux avancent par heures entières : l'heure obtenue dépendrait de la minute réelle, et « 23 h 59 » ne tomberait juste qu'une minute par heure. Un fuseau réglable par duo reste une piste du lot 4, pour des couples à l'étranger.
- **Code secret ou authentification propre à G2** : rejetée. Sur Azrael, il n'y a pas de vrais couples hors démonstration ; un code de plus est une étape de plus devant le jury, pour protéger des comptes de démo.
- **Horloge propre à chaque duo** : rejetée. Il faudrait lire l'heure après l'identification du joueur, donc changer le cycle de requête (doc technique § 2.2), et la règle « l'heure est lue une fois, puis transmise » ne tiendrait plus.
- **Bouton « heure réelle »** qui remet l'écart à zéro : rejetée. Revenir en arrière daterait « du futur » les faits déjà enregistrés (expiration, perte de PV, journées jouées) ; on désactive la démonstration dans la configuration à la place.
- **Heure saisie librement** : rejetée. Elle permettrait un retour en arrière et ouvrirait l'injection d'une date arbitraire.

## Consequences

- Compromis sécurité contre fluidité, accepté : pendant que la démonstration est active, toute personne qui connaît l'adresse de G2 peut avancer l'heure de tout le serveur. Désactivée, G2 répond comme un écran inconnu (G1) et l'écart en base est ignoré.
- Le réglage passe en `POST` avec jeton CSRF, comme toute écriture (doc technique § 3.7) : un lien piégé ne déplace pas l'heure.
- L'écart ne fait que croître et reste en base d'une démonstration à l'autre : l'heure simulée ne recule pas quand on désactive puis réactive la démonstration. Les comptes joués pendant une démo gardent des faits datés dans le futur : on les supprime après la démo (F3).
- L'inactivité de la session se mesure en heure réelle : un saut de l'heure du jeu ne déconnecte pas les joueurs.
- La recette et la vérification d'un écran gardent leur propre réglage local (`HORLOGE_SERVEUR_LOCAL`, `scripts/servir.sh`), prioritaire sur l'écart en base et absent d'Azrael.
