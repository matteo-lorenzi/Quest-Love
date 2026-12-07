// Bouton œil des champs mot de passe — A2 Inscription et A3 Connexion — parcours 1 (entrée dans le jeu) — lot 1 — A. Amélioration seulement : sans ce script, aucun bouton, le champ reste masqué (doc technique § 4.3).

// Deux dessins au trait, couleur du texte : œil ouvert (afficher) et œil barré (masquer). Le nom du bouton porte le sens, le dessin est caché aux technologies d'assistance.
var OEIL = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
var OEIL_BARRE = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M3 3l18 18"/></svg>';

document.querySelectorAll('.champ input[type="password"]').forEach(function (champ) {
    // Le champ passe dans une enveloppe pour que le bouton se place à sa droite, dans la pilule. Son autocomplete ne change pas : les gestionnaires de mots de passe le remplissent toujours.
    var saisie = document.createElement('span');
    saisie.className = 'champ__saisie';
    champ.parentNode.insertBefore(saisie, champ);
    saisie.appendChild(champ);

    var bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'champ__oeil';
    saisie.appendChild(bouton);

    function montrer(visible) {
        champ.type = visible ? 'text' : 'password';
        bouton.setAttribute('aria-pressed', String(visible));
        bouton.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        bouton.innerHTML = visible ? OEIL_BARRE : OEIL;
    }
    montrer(false);

    bouton.addEventListener('click', function () {
        montrer(champ.type === 'password');
    });

    // Masqué à l'envoi : un champ texte serait gardé en clair dans l'historique de saisie du navigateur.
    if (champ.form) {
        champ.form.addEventListener('submit', function () {
            montrer(false);
        });
    }
});
