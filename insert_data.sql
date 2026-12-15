-- 4 motos avec leur versement minimum
INSERT INTO moto (immatriculation, versement_min) VALUES
    ('3456 TBA', 80000),
    ('1234 TAB', 50000),
    ('1234 TCB', 70000),
    ('7890 TBC', 60000);

-- 4 livreurs
INSERT INTO livreur (nom) VALUES
    ('Rakoto'),
    ('Rabe'),
    ('Rabofy'),
    ('Randria');

-- 2 dépôts
INSERT INTO depot (nom) VALUES
    ('Dépôt Isotry'),
    ('Dépôt Andraharo');

-- 4 zones (Ajout : Ambohibao)
INSERT INTO zone (nom) VALUES
    ('Analakely'),
    ('Ivandry'),
    ('Ankorondrano'),
    ('Ambohibao');

-- Distance par couple dépôt et zone (Ajout : dernière ligne)
INSERT INTO distance (id_depot, id_zone, km) VALUES
    (1, 1, 8),
    (1, 2, 12),
    (1, 3, 10),
    (2, 1, 15),
    (1, 4, 14);

-- Pourcentages du salaire
INSERT INTO taux_salaire (date_effet, pct_haut, pct_bas) VALUES
    ('2026-01-01', 25, 8);

-- Tournées sur 2 mois (Ajout : les deux lignes de novembre)
INSERT INTO tournee (date_debut, date_fin, id_moto, id_livreur, id_depot, id_zone, recette, carburant) VALUES
    ('2026-11-20 08:00', '2026-11-20 10:00', 1, 1, 1, 4, 40000, 9000),
    ('2026-11-20 10:30', '2026-11-20 12:00', 1, 1, 1, 1, 30000, 7000),
    ('2026-12-01 08:00', '2026-12-01 10:30', 1, 1, 1, 1, 45000, 8000),
    ('2026-12-01 11:00', '2026-12-01 14:00', 1, 1, 1, 2, 60000, 12000),
    ('2026-12-01 08:30', '2026-12-01 11:00', 2, 2, 1, 3, 30000, 9000),
    ('2026-12-01 13:00', '2026-12-01 16:00', 2, 2, 1, 1, 25000, 7000),
    ('2026-12-01 09:00', '2026-12-01 12:00', 3, 3, 2, 1, 50000, 15000),
    ('2026-12-02 08:00', '2026-12-02 10:30', 1, 2, 1, 2, 55000, 11000),
    ('2026-12-02 11:30', '2026-12-02 14:00', 1, 2, 1, 3, 40000, 9500),
    ('2026-12-02 08:00', '2026-12-02 11:00', 2, 3, 1, 1, 20000, 7000),
    ('2026-12-02 09:00', '2026-12-02 12:30', 3, 1, 2, 1, 70000, 15000),
    ('2026-12-03 08:00', '2026-12-03 10:30', 1, 1, 1, 1, 30000, 8000),
    ('2026-12-03 09:00', '2026-12-03 12:00', 3, 2, 1, 2, 35000, 12000),
    ('2026-12-04 08:00', '2026-12-04 11:00', 1, 3, 1, 3, 38000, 9000),
    ('2026-12-04 09:00', '2026-12-04 12:00', 3, 1, 2, 1, 25000, 15000);

-- Pannes (Ajout : dernière ligne, à cheval sur novembre et décembre)
INSERT INTO panne (id_moto, date_debut, date_fin) VALUES
    (1, '2026-11-10', '2026-11-14'),
    (2, '2026-12-03', '2026-12-05'),
    (3, '2026-12-08', '2026-12-09'),
    (4, '2026-11-29', '2026-12-02');
