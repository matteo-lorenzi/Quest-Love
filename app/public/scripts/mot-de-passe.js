// Champs mot de passe — A2 Inscription et A3 Connexion — parcours 1 (entrée dans le jeu) — lot 1 — A. Bouton œil (A2, A3) et coche des critères du mot de passe (A2). Amélioration seulement : sans ce script, aucun bouton, le champ reste masqué, les critères restent en texte sans coche (doc technique § 4.3).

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

// Critères du mot de passe (A2) : chacun se coche dès qu'il est rempli, à chaque frappe, collage compris. Le serveur reste seul juge à l'envoi.
var liste = document.getElementById('criteres-mdp');
var champCriteres = document.getElementById('mdp');
if (liste && champCriteres) {
    // Mêmes tests que CompteService::inscrire() ; longueur comptée comme lui, en points de code après NFC (cadrage § 6.6). Bornes lues dans la page : une seule source, les constantes du service.
    var min = Number(liste.dataset.min);
    var max = Number(liste.dataset.max);
    var TESTS = {
        longueur: function (mdp) { var n = Array.from(mdp).length; return n >= min && n <= max; },
        majuscule: function (mdp) { return /\p{Lu}/u.test(mdp); },
        minuscule: function (mdp) { return /\p{Ll}/u.test(mdp); },
        chiffre: function (mdp) { return /\p{N}/u.test(mdp); },
        special: function (mdp) { return /[^\p{L}\p{N}\p{M}\p{Cc}\p{Cf}]/u.test(mdp); }
    };

    // Deux dessins de même largeur, pour que la ligne ne bouge pas quand un critère se coche : cercle vide (manquant) et cercle coché (rempli). L'état est dit en texte masqué, jamais par le dessin ou la couleur seuls (cadrage § 9).
    var VIDE = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>';
    var COCHE = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg>';

    var criteres = Array.prototype.map.call(liste.querySelectorAll('[data-critere]'), function (li) {
        var dessin = document.createElement('span');
        dessin.className = 'formulaire__etat-critere';
        var etat = document.createElement('span');
        etat.className = 'texte-masque';
        li.insertBefore(dessin, li.firstChild);
        li.appendChild(etat);
        return { li: li, test: TESTS[li.dataset.critere], dessin: dessin, etat: etat };
    });

    // Pas de région dynamique : une annonce à chaque frappe serait répétitive ; le lecteur d'écran relit la liste par aria-describedby en revenant sur le champ.
    function cocher() {
        var mdp = champCriteres.value.normalize('NFC');
        criteres.forEach(function (critere) {
            var rempli = critere.test(mdp);
            critere.li.classList.toggle('formulaire__critere--rempli', rempli);
            critere.dessin.innerHTML = rempli ? COCHE : VIDE;
            critere.etat.textContent = rempli ? ' (fait)' : ' (manquant)';
        });
    }
    champCriteres.addEventListener('input', cocher);
    cocher();
}
