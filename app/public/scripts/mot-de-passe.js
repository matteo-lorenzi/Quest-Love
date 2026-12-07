// Bouton œil des champs mot de passe — A2 Inscription et A3 Connexion — parcours 1 (entrée dans le jeu) — lot 1 — A. Amélioration seulement : sans ce script, aucun bouton, le champ reste masqué (doc technique § 4.3).

// Deux dessins au trait, couleur du texte : œil ouvert (afficher) et œil barré (masquer). Le nom du bouton porte le sens, le dessin est caché aux technologies d'assistance. Taille en CSS, en rem.
var OEIL = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
var OEIL_BARRE = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M3 3l18 18"/></svg>';

document.querySelectorAll('.champ input[type="password"]').forEach(function (mdp) {
    // Le champ passe dans une enveloppe pour que le bouton se place à sa droite, dans la pilule. Son autocomplete ne change pas : les gestionnaires de mots de passe le remplissent toujours.
    var enveloppe = document.createElement('span');
    enveloppe.className = 'champ__saisie';
    mdp.parentNode.insertBefore(enveloppe, mdp);
    enveloppe.appendChild(mdp);

    var bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'champ__oeil';
    enveloppe.appendChild(bouton);

    function montrer(visible) {
        mdp.type = visible ? 'text' : 'password';
        bouton.setAttribute('aria-pressed', String(visible));
        bouton.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        bouton.innerHTML = visible ? OEIL_BARRE : OEIL;
    }
    montrer(false);

    bouton.addEventListener('click', function () {
        montrer(mdp.type === 'password');
    });

    // Masqué à l'envoi comme au départ de la page (lien, retour, rechargement) : un champ texte serait gardé en clair dans l'historique de saisie ou restauré tel quel par le navigateur.
    if (mdp.form) {
        mdp.form.addEventListener('submit', function () {
            montrer(false);
        });
    }
    window.addEventListener('pagehide', function () {
        montrer(false);
    });
});
