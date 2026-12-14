<?php
// Crée la base SQLite et les données de test : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

foreach (['tournee', 'panne', 'taux_salaire', 'trajet', 'livreur', 'moto'] as $t) {
    $pdo->exec("DROP TABLE IF EXISTS $t");
}

$pdo->exec('CREATE TABLE moto (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL,
    versement_min REAL NOT NULL
)');
$pdo->exec('CREATE TABLE livreur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');
// distance connue à l\'avance selon dépôt de départ + zone de livraison
$pdo->exec('CREATE TABLE trajet (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    depot TEXT NOT NULL,
    zone TEXT NOT NULL,
    km REAL NOT NULL
)');
$pdo->exec('CREATE TABLE tournee (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    id_moto INTEGER NOT NULL REFERENCES moto(id),
    id_livreur INTEGER NOT NULL REFERENCES livreur(id),
    id_trajet INTEGER NOT NULL REFERENCES trajet(id),
    recette REAL NOT NULL,
    carburant REAL NOT NULL
)');
$pdo->exec('CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_moto INTEGER NOT NULL REFERENCES moto(id),
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL
)');
// Historique des pourcentages : chaque modification ajoute une ligne avec sa date d'effet
$pdo->exec('CREATE TABLE taux_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL,
    pct_haut REAL NOT NULL,
    pct_bas REAL NOT NULL
)');

function inserer(PDO $pdo, string $sql, array $rows): void
{
    $st = $pdo->prepare($sql);
    foreach ($rows as $r) { $st->execute($r); }
}

inserer($pdo, 'INSERT INTO moto (immatriculation, versement_min) VALUES (?,?)', [
    ['3456 TBA', 80000],
    ['1234 TAB', 50000],
    ['7890 TBC', 60000],
]);
inserer($pdo, 'INSERT INTO livreur (nom) VALUES (?)', [['Rakoto'], ['Rabe'], ['Randria']]);
inserer($pdo, 'INSERT INTO trajet (depot, zone, km) VALUES (?,?,?)', [
    ['Dépôt Isotry', 'Analakely', 8],
    ['Dépôt Isotry', 'Ivandry', 12],
    ['Dépôt Isotry', 'Ankorondrano', 10],
    ['Dépôt Andraharo', 'Analakely', 15],
]);
inserer($pdo, 'INSERT INTO taux_salaire (date_effet, pct_haut, pct_bas) VALUES (?,?,?)', [
    ['2026-01-01', 25, 8],
]);
// date_debut, date_fin, id_moto, id_livreur, id_trajet, recette, carburant
inserer($pdo, 'INSERT INTO tournee (date_debut, date_fin, id_moto, id_livreur, id_trajet, recette, carburant) VALUES (?,?,?,?,?,?,?)', [
    ['2026-12-01 08:00', '2026-12-01 10:30', 1, 1, 1, 45000, 8000],
    ['2026-12-01 11:00', '2026-12-01 14:00', 1, 1, 2, 60000, 12000],
    ['2026-12-01 08:30', '2026-12-01 11:00', 2, 2, 3, 30000, 9000],
    ['2026-12-01 13:00', '2026-12-01 16:00', 2, 2, 1, 25000, 7000],
    ['2026-12-01 09:00', '2026-12-01 12:00', 3, 3, 4, 50000, 15000],
    ['2026-12-02 08:00', '2026-12-02 10:30', 1, 2, 2, 55000, 11000],
    ['2026-12-02 11:30', '2026-12-02 14:00', 1, 2, 3, 40000, 9500],
    ['2026-12-02 08:00', '2026-12-02 11:00', 2, 3, 1, 20000, 7000],
    ['2026-12-02 09:00', '2026-12-02 12:30', 3, 1, 4, 70000, 15000],
    ['2026-12-03 08:00', '2026-12-03 10:30', 1, 1, 1, 30000, 8000],
    ['2026-12-03 09:00', '2026-12-03 12:00', 3, 2, 2, 35000, 12000],
    ['2026-12-04 08:00', '2026-12-04 11:00', 1, 3, 3, 38000, 9000],
    ['2026-12-04 09:00', '2026-12-04 12:00', 3, 1, 4, 25000, 15000],
]);
// id_moto, date_debut, date_fin
inserer($pdo, 'INSERT INTO panne (id_moto, date_debut, date_fin) VALUES (?,?,?)', [
    [1, '2026-11-10', '2026-11-14'],
    [2, '2026-12-03', '2026-12-05'],
    [3, '2026-12-08', '2026-12-09'],
]);
echo "Base créée : database/app.sqlite\n";
