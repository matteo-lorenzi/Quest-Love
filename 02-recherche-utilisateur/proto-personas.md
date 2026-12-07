# Proto-personas — Quest & Love

**Auteurs :** Sheyrel, Matteo
**Version 2 — 7 décembre 2026.** Remplace la version 1 du 14/09/2026 : chaque trait renvoie à sa source, les traits sans source sont retirés, un persona secondaire et un persona négatif sont ajoutés.

> **Statut : proto-personas.** Aucune donnée utilisateur n'a encore été recueillie : ces fiches reflètent les choix et les hypothèses du binôme. Sources, codage, matrice et justification trait par trait : [`personas-justification.md`](personas-justification.md). Les codes entre parenthèses (S1, S4…) renvoient à sa grille de codage.
>
> Prénoms : convention de rédaction, repris de la version 1 pour la continuité. « [À compléter] » signale un champ sans source.

| Persona | Type | En une phrase |
|---|---|---|
| P1 — Sylvianne | Primaire | Crée le duo et veut que le jeu démarre vite. |
| P2 — Joul | Primaire | Rejoint le duo sans l'avoir choisi et décroche s'il se sent en faute. |
| P3 — Joueur du soir | Secondaire | N'ouvre l'application qu'après 12 h, donc ne peut pas jouer. |
| N1 — Couple en quête d'intime ou de conversation | Négatif | Attend ce que l'application refuse d'être. |

---

## P1 — Sylvianne, initiatrice joueuse (primaire)

**Identité.** En couple, dans la cible 20–35 ans, à l'aise avec le mobile (CU § 5). Âge précis, situation : [À compléter].
**Citation :** [À compléter — aucun verbatim recueilli].

**Objectifs et besoins**
- Casser la routine du couple par le jeu, par envie plutôt que par besoin (CU § 1 ; LC 4).
- Former le duo vite : créer son compte, partager le code, voir le partenaire arriver (S1).
- Peu d'effort par jour (S10, hypothèse LC 6).

**Freins**
- Rester seule devant un écran d'attente quand le partenaire tarde à rejoindre ou à finir l'onboarding (S2).
- Lassitude si les défis se répètent (LC 6, hypothèse).

**Comportements**
- Lance les initiatives dans le couple (S3, hypothèse de recrutement du focus group).
- Habitudes numériques, moment d'usage : [À compléter].

**Contexte d'usage.** Sur son téléphone (CU § 5). Où, quand, avec qui : [À compléter].

**Implications de conception**
- Inscription courte, sans adresse électronique (A2 ; CU § 10).
- Code d'invitation partageable et message d'attente explicite (B1 ; variante d'attente de B2).
- Pas de répétition d'un défi avant 50 jours de jeu (CU § 4.6).

**Hypothèse à tester :** H1, le tirage de 3 défis donne un sentiment de choix sans paralysie.

---

## P2 — Joul, invité prudent (primaire)

**Identité.** En couple, dans la cible 20–35 ans (CU § 5). A reçu un code d'invitation de son ou sa partenaire (S1). Âge précis, situation : [À compléter].
**Citation :** [À compléter — aucun verbatim recueilli].

**Objectifs et besoins**
- Juger si l'application vaut l'effort avant de s'y engager (S3 ; PP1).
- Comprendre les règles sans être bloqué par elles (S2).
- Pouvoir dire non un jour donné, sans conséquence (S6).

**Freins**
- Perte de PV ou gage vécus comme une punition ou une culpabilisation (S4, hypothèse H2).
- Méfiance envers la collecte de données (S14, PP1 seulement, confiance très faible).

**Comportements**
- Plutôt sceptique face aux applications de couple (S3, hypothèse de recrutement du focus group).
- Habitudes numériques, moment d'usage : [À compléter].

**Contexte d'usage.** Arrive par un lien ou un code reçu (A1, variante « invitation reçue »). Où, quand : [À compléter].

**Implications de conception**
- Code de l'invitation conservé, prérempli en salle d'attente et validé d'un clic (CU § 8.5).
- Onboarding passable écran par écran, règles consultables à tout moment (B2, B3).
- « Pas aujourd'hui » et journée blanche sans perte de PV (CU § 4.2).
- Voix du maître du jeu qui ne juge jamais le joueur, en particulier sur D1 et D5 (CU § 8.2).

**Hypothèses à tester :** H2, la perte de PV et le gage sont perçus comme ludiques ; H4, l'invité forme le duo sans aide.

---

## P3 — Joueur du soir (secondaire)

**Identité.** N'importe quel membre du duo, initiateur ou invité. Défini par un seul trait : il n'ouvre l'application qu'après 12 h (S7, S8). Existence supposée par le cadrage, fréquence inconnue.
**Citation :** [À compléter — aucun verbatim recueilli].

**Objectifs et besoins**
- Jouer au moment où il est disponible (S8).
- Comprendre pourquoi la journée est blanche quand il arrive trop tard (S7).

**Freins**
- La bascule de 12 h l'empêche de jouer : choix assumé du cadrage, pas un défaut (CU § 4.2 ; CU § 13).
- Aucune notification au lot 1 pour le prévenir (CU § 6.5).

**Comportements, contexte d'usage :** [À compléter].

**Implications de conception**
- Accueil « aucun jeu » qui nomme la cause, sans culpabiliser (C1 ; CU § 8.2).
- Bascule de 12 h annoncée dès l'onboarding, deuxième règle (B2 ; CU § 8.5).

**Pourquoi secondaire.** Le cadrage a choisi de ne pas le servir en priorité (CU § 4.2). Ses besoins ne contredisent pas ceux de P1 et P2 tant que la règle lui est expliquée.

**Hypothèses à tester :** H3, la bascule de 12 h reste jouable ; H5, les journées blanches dues au choix manquant restent rares.

---

## N1 — Couple en quête d'intime ou de conversation (négatif)

**Qui.** Un couple qui cherche à pimenter sa relation par des défis intimes (LC 3), ou à échanger dans l'outil.

**Pourquoi il n'est pas servi.** L'application n'est ni une application intime ni une messagerie (CU § 1). Ce registre rend aussi l'application démontrable devant un jury et testable par des tiers (CU § 1).

**Implications de conception**
- L'accueil public annonce le registre drôle et non intime (A1).
- Toute demande de conversation, de commentaire ou de défi intime est refusée (CU § 1).

**Hypothèse à tester :** H6, un visiteur comprend dès A1 que les défis ne sont pas intimes.

---
_Proto-personas — à confirmer par la recherche utilisateur (focus group, couple témoin)._
