<?php
// Crée la base SQLite à partir des deux scripts SQL : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Création des tables
$pdo->exec(file_get_contents(__DIR__ . '/../create_tables.sql'));

// Insertion des données de test
$pdo->exec(file_get_contents(__DIR__ . '/../insert_data.sql'));

echo "Base créée : database/app.sqlite\n";
