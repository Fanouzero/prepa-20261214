-- 1. Liste par jour des motos et du livreur correspondant
SELECT date(t.date_debut) AS jour,
       m.immatriculation AS moto,
       l.nom AS livreur
FROM tournee t
JOIN moto m ON m.id = t.id_moto
JOIN livreur l ON l.id = t.id_livreur
GROUP BY date(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

-- 1.a Ajout de la colonne kilomètres effectués
-- La distance vient de la table distance (couple dépôt, zone de la tournée)
SELECT date(t.date_debut) AS jour,
       m.immatriculation AS moto,
       l.nom AS livreur,
       SUM(d.km) AS km
FROM tournee t
JOIN moto m ON m.id = t.id_moto
JOIN livreur l ON l.id = t.id_livreur
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY date(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

-- 1.b Ajout de la colonne montant recette
SELECT date(t.date_debut) AS jour,
       m.immatriculation AS moto,
       l.nom AS livreur,
       SUM(d.km) AS km,
       SUM(t.recette) AS recette
FROM tournee t
JOIN moto m ON m.id = t.id_moto
JOIN livreur l ON l.id = t.id_livreur
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY date(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

-- 1.c Ajout de la colonne montant carburant
SELECT date(t.date_debut) AS jour,
       m.immatriculation AS moto,
       l.nom AS livreur,
       SUM(d.km) AS km,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM tournee t
JOIN moto m ON m.id = t.id_moto
JOIN livreur l ON l.id = t.id_livreur
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY date(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

-- 2. Total du bénéfice par moto (bénéfice = recette - carburant)
SELECT m.immatriculation AS moto,
       SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN moto m ON m.id = t.id_moto
GROUP BY m.id, m.immatriculation
ORDER BY moto;

-- 3. Total du bénéfice par jour
SELECT date(t.date_debut) AS jour,
       SUM(t.recette - t.carburant) AS benefice
FROM tournee t
GROUP BY date(t.date_debut)
ORDER BY jour;

-- 4. Tournées les plus rentables de chaque jour
-- On garde les tournées dont le bénéfice égale le maximum de leur jour
SELECT date(t.date_debut) AS jour,
       m.immatriculation AS moto,
       l.nom AS livreur,
       dp.nom AS depot,
       z.nom AS zone,
       t.recette - t.carburant AS benefice
FROM tournee t
JOIN moto m ON m.id = t.id_moto
JOIN livreur l ON l.id = t.id_livreur
JOIN depot dp ON dp.id = t.id_depot
JOIN zone z ON z.id = t.id_zone
WHERE t.recette - t.carburant = (
    SELECT MAX(t2.recette - t2.carburant)
    FROM tournee t2
    WHERE date(t2.date_debut) = date(t.date_debut)
)
ORDER BY jour;
