-- Évolution du schéma du 17/12/2026 — G2 Horloge de démonstration — Retouches — commun (spec #165, doc technique § 6.3 « Faire évoluer le schéma »).
-- À importer une fois par phpMyAdmin sur une base créée avant cette date (Azrael), après un export de sauvegarde. Déjà inclus dans schema.sql.
-- Même définition que dans schema.sql (le test du schéma les compare).
CREATE TABLE IF NOT EXISTS horloge_demonstration (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  ecart_secondes INT NOT NULL,
  date_reglage DATETIME NOT NULL,
  CONSTRAINT ck_horloge_demonstration_une_ligne CHECK (id = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
