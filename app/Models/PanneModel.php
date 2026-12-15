<?php
namespace App\Models;

use PDO;

/** Accès à la table panne. */
class PanneModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT p.*, m.immatriculation FROM panne p
             JOIN moto m ON m.id = p.id_moto
             ORDER BY p.date_debut'
        )->fetchAll();
    }

    public function ajouter(int $idMoto, string $debut, string $fin): void
    {
        $st = $this->db->prepare(
            'INSERT INTO panne(id_moto, date_debut, date_fin)
             VALUES (?,?,?)'
        );
        $st->execute([$idMoto, $debut, $fin]);
    }
}

