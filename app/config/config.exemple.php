<?php
// Configuration d'exemple — aucun écran — lot 1 — commun. À copier en config.php, jamais versionné (doc technique § 6.1).

// Valeurs de WAMP (développement). Sur Azrael (doc technique § 6.1) : hôte '127.0.0.1;port=3307' (le port se glisse dans le DSN),
// base 'weuxNN_XXX_quest_love' créée dans phpMyAdmin, et le compte 'weuxNN_XXX' fourni par l'école, seul compte disponible.
// Hors Azrael, ne pas garder `root` sans mot de passe : créer un utilisateur dédié aux seuls droits SELECT, INSERT, UPDATE et DELETE
// sur la base (pas de DROP ni de CREATE ; le schéma se charge avec un compte plus fort).
// `sql/demonstration.sql` et ses comptes de démonstration ne se chargent jamais sur Azrael.
const BDD_HOTE = 'localhost';
const BDD_NOM = 'quest_love';
// Marqueurs /*secret(*/…/*)*/ : debug.php affiche « …secret… » au lieu de la valeur ; garder valeur et marqueurs sur une ligne.
const BDD_UTILISATEUR = /*secret(*/'root'/*)*/;
const BDD_MOT_DE_PASSE = /*secret(*/''/*)*/;

// Clé des empreintes d'IP et de session de la table tentative (HMAC), propre à chaque installation.
// À générer une fois : php -r "echo bin2hex(random_bytes(32)), PHP_EOL;" ; vide, la première tentative échoue.
// La changer remet à zéro les compteurs en cours, sans autre effet.
const CLE_SECRETE_TENTATIVES = /*secret(*/''/*)*/;

// Horloge de démonstration (doc technique § 3.8) : true le temps d'une soutenance, l'heure du jeu prend alors l'écart enregistré en base.
// false en fonctionnement normal : l'heure du jeu est l'heure réelle, l'écart en base est ignoré (il y reste pour la démonstration suivante).
const HORLOGE_DEMONSTRATION = false;
