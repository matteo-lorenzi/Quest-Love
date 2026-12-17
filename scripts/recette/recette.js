// Recette dans le navigateur des 28 cadres du lot 1 et de G2 (lot Retouches) (cadrage § 9) — tous écrans — lancée par bash scripts/recette.sh, en local et par la CI.
// Seule carte « cadre → compte de démonstration → adresse » du dépôt : un écran ajouté au lot y ajoute son scénario.
// Usage : node scripts/recette/recette.js <url de base> <matin|apres-midi|demonstration> <dossier de sortie>

const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const MOT_DE_PASSE = 'Quest-Love-demo-2026!'; // commun au jeu de démonstration (sql/demonstration.sql)

// Un scénario = un contexte de navigateur neuf. compte : identifiant de démonstration (absent : visiteur).
// Chaque étape : adresse (ou formulaire à envoyer, ou null pour la page où mène la connexion) et preuve de l'écran attendu,
// un sélecteur (attendu) ou un début de titre (titre). La preuve échoue si le jeu de démonstration ne mène plus au cadre.
// Une connexion consomme l'état de démonstration (un événement ne s'affiche qu'une fois) : l'ordre des étapes compte.
const SCENARIOS = {
    matin: [
        { cadre: 'A1', etapes: [{ url: '?ecran=bienvenue', attendu: '.presentation:not(.presentation--invitation)' }, { url: '?ecran=bienvenue&code=ABCD2345', attendu: '.presentation--invitation' }] },
        { cadre: 'A2', etapes: [{ url: '?ecran=inscription', attendu: '.formulaire' }, { formulaire: { '#identifiant': 'lea', '#pseudo': 'X', '#mdp': 'court' }, titre: 'Erreur' }] },
        { cadre: 'A3', etapes: [{ url: '?ecran=connexion', attendu: '.formulaire' }, { formulaire: { '#identifiant': 'lea', '#mdp': 'mauvais-mot' }, titre: 'Erreur' }] },
        { cadre: 'A4', etapes: [{ url: '?ecran=legal', attendu: '.texte-legal' }] },
        { cadre: 'G1', etapes: [{ url: '?ecran=introuvable', attendu: '.bloc-evenement--erreur' }] },
        { cadre: 'B1, F1 sans duo', compte: 'sylvianne', etapes: [{ attendu: '.code-invitation' }, { url: '?ecran=profil', attendu: '.identite' }] },
        { cadre: 'B1 code refusé', compte: 'joul', etapes: [{ attendu: '.code-invitation' }, { formulaire: { '#code': 'ZZZZ2222' }, titre: 'Erreur' }] },
        // B1 « déjà en duo » : seul un code reçu par lien y mène un joueur en duo.
        { cadre: 'C1 état 1, B1 déjà en duo, B3, F1, F2, F3', compte: 'lea', etapes: [
            { attendu: '.socle-c1--question' }, { url: '?ecran=accueil&confirmer=non', attendu: '.panneau-confirmation' },
            { url: '?ecran=salle-attente&code=ABCD2345', attendu: '.message-attente--deja-en-duo' }, { url: '?ecran=regles', attendu: '.regle' },
            { url: '?ecran=profil', attendu: '.identite' }, { url: '?ecran=quitter-duo', attendu: '.bloc-evenement--irreversible' },
            { url: '?ecran=supprimer-compte', attendu: '.bloc-evenement--irreversible' }] },
        { cadre: 'B2', compte: 'enzo', etapes: [{ attendu: '.etape-onboarding' }] },
        { cadre: 'B2 attente, F1 sans accès au jeu', compte: 'chloe', etapes: [{ attendu: '.etape-onboarding--attente' }, { url: '?ecran=profil', attendu: '.identite' }] },
        { cadre: 'D3', compte: 'marc', etapes: [{ attendu: '.bloc-evenement--dissous' }] },
        { cadre: 'C1 état 2', compte: 'ines', etapes: [{ attendu: '.socle-c1--attente-partenaire' }] },
        { cadre: 'C1 état 1 (partenaire a dit oui)', compte: 'hugo', etapes: [{ attendu: '.socle-c1--question' }] },
        { cadre: 'C1 état 3, C2', compte: 'eva', etapes: [{ attendu: '.socle-c1--a-tirer' }, { url: '?ecran=tirage', attendu: '.eventail:not(.eventail--pioche)' }, { url: '?ecran=tirage&carte=1', attendu: '.eventail--pioche' }] },
        { cadre: 'C1 état 4', compte: 'ana', etapes: [{ attendu: '.socle-c1--defi-envoye' }] },
        { cadre: 'C1 état 5', compte: 'lina', etapes: [{ attendu: '.socle-c1--defi-revele' }, { url: '?ecran=defi-recu', attendu: '.carte-defi' }] },
        { cadre: 'C1 état 6, C3', compte: 'iris', etapes: [{ attendu: '.socle-c1' }, { url: '?ecran=defi-recu', attendu: '.carte-defi' }, { url: '?ecran=defi-recu&confirmer=realise', attendu: '.panneau-confirmation' }] },
        { cadre: 'C1 défi réalisé, C3 réalisé', compte: 'yann', etapes: [{ attendu: '.socle-c1' }, { url: '?ecran=defi-recu', attendu: '.carte-defi' }] },
        { cadre: 'C1 journée blanche', compte: 'paul', etapes: [{ attendu: '.socle-c1--journee-blanche' }] },
        { cadre: 'C1 premier jour demain', compte: 'zoe', etapes: [{ attendu: '.socle-c1--premier-jour-demain' }] },
        // Duo 12, le pire cas des textes ajustés (spec #160) : pseudo de 30 « W » et identifiant de 30 « m », appairé au pseudo de 30 émojis.
        // Chacun voit les deux pseudos sur C1 et celui de l'autre sur la carte duo de F1 et de B1 « déjà en duo » (code reçu par lien, comme pour lea).
        { cadre: 'C1, F1, B1 déjà en duo pseudo le plus large', compte: 'mmmmmmmmmmmmmmmmmmmmmmmmmmmmmm', etapes: [
            { attendu: '.socle-c1--question' }, { url: '?ecran=profil', attendu: '.identite' }, { url: '?ecran=salle-attente&code=ABCD2345', attendu: '.message-attente--deja-en-duo' },
        ] },
        { cadre: 'C1, F1, B1 déjà en duo pseudo en émojis', compte: 'emojis', etapes: [
            { attendu: '.socle-c1--question' }, { url: '?ecran=profil', attendu: '.identite' }, { url: '?ecran=salle-attente&code=ABCD2345', attendu: '.message-attente--deja-en-duo' },
        ] },
        // Duo 13 : B2 attente, titre « En attente de » et carte duo avec le pseudo de 30 « M » du partenaire.
        { cadre: 'B2 attente pseudo le plus large', compte: 'mila', etapes: [{ attendu: '.etape-onboarding--attente' }] },
        { cadre: 'D1, D5', compte: 'rose', etapes: [{ attendu: '.bloc-evenement--expire' }, { url: '?ecran=evenement', attendu: '.bloc-evenement--zero' }] },
    ],
    // Après la bascule de midi : le rattrapage annule la mission de Jade, que son partenaire n'a pas suivie.
    'apres-midi': [
        { cadre: 'C1 journée blanche, l\'un n\'a pas choisi', compte: 'jade', etapes: [{ attendu: '.socle-c1--journee-blanche-sans-choix' }] },
    ],
    // Horloge de démonstration active (servir.sh --demo, à l'heure réelle) : G2 n'est ouverte que dans ce mode (spec #165).
    demonstration: [
        { cadre: 'G2', etapes: [{ url: '?ecran=horloge', attendu: '.horloge-demonstration' }] },
    ],
};

// Mesures faites dans la page : contraste de chaque texte visible contre le fond de ses ancêtres, cibles de 44 px, débordement.
// Limite : un fond en image ou un élément posé par-dessus n'est pas vu ; le texte de ::before et ::after (décor) non plus.
function mesurer() {
    const lire = (c) => c.match(/[\d.]+/g).map(Number);
    const luminance = ([r, g, b]) => {
        const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4; };
        return 0.2126 * f(r) + 0.7152 * f(g) + 0.0722 * f(b);
    };
    const fondre = (dessus, dessous) => [0, 1, 2].map((i) => dessus[i] * (dessus[3] ?? 1) + dessous[i] * (1 - (dessus[3] ?? 1)));
    const fond = (el) => {
        const couches = [];
        for (let e = el; e; e = e.parentElement) {
            const c = lire(getComputedStyle(e).backgroundColor);
            if ((c[3] ?? 1) > 0) { couches.push(c); if ((c[3] ?? 1) >= 1) break; }
        }
        return couches.reduceRight((dessous, c) => fondre(c, dessous), [255, 255, 255]);
    };
    const ecarts = [];
    const vus = new Set();
    const parcours = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    while (parcours.nextNode()) {
        const el = parcours.currentNode.parentElement;
        if (!parcours.currentNode.textContent.trim() || vus.has(el)) continue;
        vus.add(el);
        const r = el.getBoundingClientRect();
        const s = getComputedStyle(el);
        if (r.width < 2 || r.height < 2 || s.visibility === 'hidden' || el.closest('.texte-masque')) continue;
        const arriere = fond(el);
        const [clair, sombre] = [luminance(fondre(lire(s.color), arriere)), luminance(arriere)].sort((a, b) => b - a);
        const ratio = (clair + 0.05) / (sombre + 0.05);
        const grand = parseFloat(s.fontSize) >= 24 || (parseFloat(s.fontSize) >= 18.66 && parseInt(s.fontWeight, 10) >= 700);
        if (ratio < (grand ? 3 : 4.5)) ecarts.push(`contraste ${ratio.toFixed(2)}:1 « ${el.textContent.trim().slice(0, 30)} »`);
    }
    document.querySelectorAll('a, button, input:not([type=hidden]), select, textarea, summary').forEach((e) => {
        const r = e.getBoundingClientRect();
        if (r.width > 0 && (r.width < 44 || r.height < 44)) ecarts.push(`cible ${Math.round(r.width)} × ${Math.round(r.height)} px « ${(e.textContent || e.name).trim().slice(0, 30)} »`);
    });
    if (document.documentElement.lang !== 'fr') ecarts.push('lang différent de fr');
    return ecarts;
}

const debordement = () => document.documentElement.scrollWidth - document.documentElement.clientWidth;

// Textes ajustés (classe texte-ajuste) et textes en police d'affiche, un par un : la mesure de la page ne voit pas un texte coupé par « … »
// ni un texte qui sort de sa boîte sans élargir la page (spec #160). Abrégé : contenu plus grand que la boîte, caché par overflow.
// Le texte est mesuré par un Range (position des lettres, « … » et lignes cachées comprises), pas par scrollWidth, qui compterait le décor de ::before et ::after.
// Déborde : lettres hors de la boîte, laissées visibles. En hauteur, il faut une demi-ligne cachée (le « … » après la dernière ligne permise) :
// une police d'affiche à interligne serré dépasse sa ligne de quelques pixels sans rien perdre. Élément en ligne non mesuré (clientWidth nul) : il n'a pas de boîte à lui.
// Mot cassé : un mot dont les lettres tombent sur deux lignes (Range du mot, deux hauteurs de ligne). Toléré sur un texte ajusté à sa taille plancher seulement,
// dernier recours d'un mot plus large que la boîte (spec #160) ; une coupure au trait d'union n'en est pas une (le segmenteur en fait deux mots).
function mesurerTextes(abregeEstUnEcart) {
    const affiche = /^"?(Big Shoulders Display|Anton)/;
    const mots = new Intl.Segmenter('fr', { granularity: 'word' });
    const auPlancher = (el, s) => {
        if (!el.classList.contains('texte-ajuste')) return false;
        const sonde = document.createElement('span');
        sonde.style.fontSize = 'var(--taille-ajuste-min)';
        el.append(sonde);
        const plancher = parseFloat(getComputedStyle(sonde).fontSize);
        sonde.remove();
        return parseFloat(s.fontSize) <= plancher + 0.5;
    };
    const motCasse = (el) => {
        for (const noeud of el.childNodes) {
            if (noeud.nodeType !== Node.TEXT_NODE) continue;
            for (const { segment, index, isWordLike } of mots.segment(noeud.textContent)) {
                if (!isWordLike || segment.length < 2) continue;
                const plage = document.createRange();
                plage.setStart(noeud, index);
                plage.setEnd(noeud, index + segment.length);
                const hauts = [...plage.getClientRects()].filter((r) => r.width > 0).map((r) => r.top);
                if (hauts.length > 1 && Math.max(...hauts) - Math.min(...hauts) > 1) return segment;
            }
        }
        return null;
    };
    const ecarts = [];
    document.querySelectorAll('body *').forEach((el) => {
        const s = getComputedStyle(el);
        if (!el.classList.contains('texte-ajuste') && !affiche.test(s.fontFamily)) return;
        if (![...el.childNodes].some((n) => n.nodeType === Node.TEXT_NODE && n.textContent.trim())) return;
        if (el.clientWidth < 2 || el.closest('.texte-masque')) return;
        const casse = motCasse(el);
        if (casse && !auPlancher(el, s)) ecarts.push(`mot cassé en plein milieu « ${casse} » dans « ${el.textContent.trim().slice(0, 30)} »`);
        const boite = el.getBoundingClientRect();
        const gauche = boite.left + el.clientLeft + parseFloat(s.paddingLeft);
        const droite = gauche + el.clientWidth - parseFloat(s.paddingLeft) - parseFloat(s.paddingRight);
        const bas = boite.top + el.clientTop + el.clientHeight;
        const plage = document.createRange();
        plage.selectNodeContents(el);
        const lettres = plage.getBoundingClientRect();
        const ligne = parseFloat(s.lineHeight) || parseFloat(s.fontSize);
        const large = lettres.right > droite + 1 || lettres.left < gauche - 1;
        const haut = lettres.bottom - bas > ligne / 2;
        const texte = `« ${el.textContent.trim().slice(0, 30)} »`;
        if ((large && s.overflowX === 'visible') || (haut && s.overflowY === 'visible')) ecarts.push(`texte qui déborde de sa boîte ${texte}`);
        else if ((large || haut) && abregeEstUnEcart) ecarts.push(`texte abrégé par « … » ${texte}`);
    });
    return ecarts;
}

// Élément focalisé sans contour ni ombre : focus invisible.
const focusInvisible = () => {
    const e = document.activeElement;
    if (!e || e === document.body) return null;
    const s = getComputedStyle(e);
    const visible = (s.outlineStyle !== 'none' && parseFloat(s.outlineWidth) > 0) || s.boxShadow !== 'none';
    return visible ? null : `${e.tagName} « ${(e.textContent || e.name || '').trim().slice(0, 30)} »`;
};

async function verifierEtape(page, base, etape, nom, sortie) {
    const ecarts = [];
    if (typeof etape.url === 'string') await page.goto(base + etape.url);
    if (etape.formulaire) {
        for (const [champ, valeur] of Object.entries(etape.formulaire)) await page.fill(champ, valeur);
        await Promise.all([page.waitForLoadState('load'), page.click('form.formulaire button[type=submit]')]);
    }
    if (etape.attendu && !(await page.$(etape.attendu))) ecarts.push(`écran attendu absent (${etape.attendu}) sur ${page.url()}`);
    if (etape.titre && !(await page.title()).startsWith(etape.titre)) ecarts.push(`titre attendu « ${etape.titre}… », lu « ${await page.title()} »`);

    // 390 px, puis la même largeur à 200 % : 195 px CSS.
    await page.setViewportSize({ width: 390, height: 844 });
    await page.screenshot({ path: path.join(sortie, `${nom}-390.png`), fullPage: true });
    ecarts.push(...await page.evaluate(mesurer));
    ecarts.push(...await page.evaluate(mesurerTextes, true));
    await page.setViewportSize({ width: 195, height: 422 });
    await page.screenshot({ path: path.join(sortie, `${nom}-200.png`), fullPage: true });
    const deborde = await page.evaluate(debordement);
    if (deborde > 0) ecarts.push(`déborde de ${deborde} px à 200 %`);
    // À 200 %, un « … » sur un pseudo extrême est toléré (cadrage § 9) : seul le débordement compte.
    ecarts.push(...(await page.evaluate(mesurerTextes, false)).map((e) => `${e} à 200 %`));
    await page.setViewportSize({ width: 390, height: 844 });

    for (let i = 0; i < 14; i++) {
        await page.keyboard.press('Tab');
        const invisible = await page.evaluate(focusInvisible);
        if (invisible && !ecarts.includes(`focus invisible : ${invisible}`)) ecarts.push(`focus invisible : ${invisible}`);
    }
    return ecarts;
}

(async () => {
    const [base, moment, sortie] = process.argv.slice(2);
    fs.mkdirSync(sortie, { recursive: true });
    // RECETTE_NAVIGATEUR : chrome (poste, Chrome installé) ou chromium (CI, navigateur fourni par Playwright).
    const navigateur = process.env.RECETTE_NAVIGATEUR || 'chrome';
    const browser = await chromium.launch(navigateur === 'chromium' ? {} : { channel: navigateur });
    let total = 0;
    for (const scenario of SCENARIOS[moment]) {
        // Contexte neuf et mouvement réduit : la recette voit ce que voit un joueur qui l'a demandé (cadrage § 9).
        const contexte = await browser.newContext({ viewport: { width: 390, height: 844 }, reducedMotion: 'reduce', locale: 'fr-FR' });
        const page = await contexte.newPage();
        const erreursPage = [];
        page.on('pageerror', (e) => erreursPage.push(`erreur JavaScript : ${e.message}`));
        // Ressource en échec (feuille, image, script) ; le code de la page elle-même est voulu (404 de G1).
        page.on('response', (r) => { if (r.status() >= 400 && r.request().resourceType() !== 'document') erreursPage.push(`ressource ${r.status()} : ${r.url()}`); });
        page.on('console', (m) => { if (m.type() === 'error' && !m.text().startsWith('Failed to load resource')) erreursPage.push(`console : ${m.text()}`); });
        try {
            if (scenario.compte) {
                await page.goto(`${base}?ecran=connexion`);
                await page.fill('#identifiant', scenario.compte);
                await page.fill('#mdp', MOT_DE_PASSE);
                await Promise.all([page.waitForLoadState('load'), page.click('form.formulaire button[type=submit]')]);
            }
            for (const [i, etape] of scenario.etapes.entries()) {
                const nom = `${moment}-${scenario.compte || scenario.cadre}-${i}`.replace(/[^\w-]+/g, '_');
                const ecarts = [...await verifierEtape(page, base, etape, nom, sortie), ...erreursPage.splice(0)];
                total += ecarts.length;
                console.log(`${ecarts.length ? 'ÉCART' : 'ok   '} ${scenario.cadre} [${scenario.compte || 'visiteur'}, étape ${i + 1}]`);
                ecarts.forEach((e) => console.log(`      ${e}`));
            }
        } catch (e) {
            total += 1;
            console.log(`ÉCART ${scenario.cadre} : ${String(e).split('\n')[0]}`);
        }
        await contexte.close();
    }
    await browser.close();
    console.log(total ? `Recette (${moment}) : ${total} écart(s), captures dans ${sortie}` : `Recette (${moment}) : conforme.`);
    process.exit(total ? 1 : 0);
})();
