<?php
namespace App\Models;

use PDO;

class LivreurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT * FROM livreur ORDER BY nom'
        )->fetchAll();
    }


    public function findTrajets(): array
    {
        return $this->db->query(
            'SELECT di.id_depot, di.id_zone, di.km, d.nom AS depot, z.nom AS zone
             FROM distance di
             JOIN depot d ON d.id = di.id_depot
             JOIN zone z ON z.id = di.id_zone
             ORDER BY d.nom, z.nom'
        )->fetchAll();
    }
}

