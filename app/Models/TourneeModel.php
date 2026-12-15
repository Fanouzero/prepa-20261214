<?php
namespace App\Models;

use PDO;

class TourneeModel
{
    public function __construct(private PDO $db) {}

        public function findAll(): array
    {
        return $this->db->query(
            'SELECT t.*, m.immatriculation, l.nom AS livreur,
                    d.nom AS depot, z.nom AS zone, di.km
             FROM tournee t
             JOIN moto m ON m.id = t.id_moto
             JOIN livreur l ON l.id = t.id_livreur
             JOIN distance di ON di.id_depot = t.id_depot AND di.id_zone = t.id_zone
             JOIN depot d ON d.id = t.id_depot
             JOIN zone z ON z.id = t.id_zone
             ORDER BY t.date_debut'
        )->fetchAll();
    }

    public function ajouter(
        string $debut,
        string $fin,
        int $idMoto,
        int $idLivreur,
        int $idDepot,
        int $idZone,
        float $recette,
        float $carburant
    ): void {
        $st = $this->db->prepare(
            'INSERT INTO tournee(
                date_debut, date_fin, id_moto, id_livreur,
                id_depot, id_zone, recette, carburant
             ) VALUES (?,?,?,?,?,?,?,?)'
        );

        $st->execute([
            $debut,
            $fin,
            $idMoto,
            $idLivreur,
            $idDepot,
            $idZone,
            $recette,
            $carburant
        ]);
    }

    //verifie si tsy mi-chevauche ny tournee 2,t'as vu t'as vu
    public function chevauche(string $debut, string $fin, int $idLivreur): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM tournee
             WHERE id_livreur = ? AND date_debut < ? AND date_fin > ?'
        );
        $st->execute([$idLivreur, $fin, $debut]);
        return $st->fetchColumn() > 0;
    }    

    public function listeParJour(): array{
        return $this->db->query(
            'SELECT date(t.date_debut) AS jour,
                    m.immatriculation,
                    l.nom AS livreur,
                    SUM(tr.km) AS km,
                    SUM(t.recette) AS recette,
                    SUM(t.carburant) AS carburant
             FROM tournee t
             JOIN moto m ON m.id = t.id_moto
             JOIN livreur l ON l.id = t.id_livreur
             JOIN trajet tr ON tr.id = t.id_trajet
             GROUP BY jour, t.id_moto, t.id_livreur
             ORDER BY jour, m.immatriculation'
        )->fetchAll();
    }

    public function beneficeParMoto(): array
    {
        return $this->db->query(
            'SELECT m.immatriculation,
                    SUM(t.recette - t.carburant) AS benefice
             FROM tournee t
             JOIN moto m ON m.id = t.id_moto
             GROUP BY t.id_moto
             ORDER BY m.immatriculation'
        )->fetchAll();
    }

    public function beneficeParJour(): array
    {
        return $this->db->query(
            'SELECT date(date_debut) AS jour,
                    SUM(recette - carburant) AS benefice
             FROM tournee
             GROUP BY jour
             ORDER BY jour'
        )->fetchAll();
    }

    public function plusRentables(): array
    {
        return $this->db->query(
            'SELECT date(t.date_debut) AS jour,
                    m.immatriculation,
                    l.nom AS livreur,
                    tr.depot,
                    tr.zone,
                    t.recette - t.carburant AS benefice
             FROM tournee t
             JOIN moto m ON m.id = t.id_moto
             JOIN livreur l ON l.id = t.id_livreur
             JOIN trajet tr ON tr.id = t.id_trajet
             WHERE (t.recette - t.carburant) = (
                 SELECT MAX(t2.recette - t2.carburant)
                 FROM tournee t2
                 WHERE date(t2.date_debut) = date(t.date_debut)
             )
             ORDER BY jour'
        )->fetchAll();
    }
}

