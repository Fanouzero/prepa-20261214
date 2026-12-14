PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS taux_salaire;
DROP TABLE IF EXISTS distance;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

CREATE TABLE moto (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL,
    versement_min REAL NOT NULL
);

CREATE TABLE livreur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE depot (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE zone (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

-- Distance en km pour chaque couple (dépôt, zone)
CREATE TABLE distance (
    id_depot INTEGER NOT NULL REFERENCES depot(id),
    id_zone INTEGER NOT NULL REFERENCES zone(id),
    km REAL NOT NULL,
    PRIMARY KEY (id_depot, id_zone)
);

CREATE TABLE tournee (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    id_moto INTEGER NOT NULL REFERENCES moto(id),
    id_livreur INTEGER NOT NULL REFERENCES livreur(id),
    id_depot INTEGER NOT NULL,
    id_zone INTEGER NOT NULL,
    recette REAL NOT NULL,
    carburant REAL NOT NULL,
    -- le couple (dépôt, zone) doit exister dans la table distance
    FOREIGN KEY (id_depot, id_zone) REFERENCES distance(id_depot, id_zone)
);

CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_moto INTEGER NOT NULL REFERENCES moto(id),
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL
);

-- Historique des pourcentages : une ligne par changement
CREATE TABLE taux_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL,
    pct_haut REAL NOT NULL,
    pct_bas REAL NOT NULL
);
