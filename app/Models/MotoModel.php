<?php
namespace App\Models;

use PDO;

class MotoModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT * FROM moto ORDER BY immatriculation'
        )->fetchAll();
    }

    public function ajouter(string $immatriculation, float $versementMin): void
    {
        $st = $this->db->prepare(
            'INSERT INTO moto(immatriculation, versement_min) VALUES (?,?)'
        );
        $st->execute([$immatriculation, $versementMin]);
    }

    public function disponibles(string $date): array
    {
        $st = $this->db->prepare(
            'SELECT * FROM moto
             WHERE id NOT IN (
                 SELECT id_moto FROM panne
                 WHERE ? BETWEEN date_debut AND date_fin
             )
             ORDER BY immatriculation'
        );
        $st->execute([$date]);
        return $st->fetchAll();
    }

    public function tauxPannes(): array
    {
        $pannes = $this->db->query(
            'SELECT p.date_debut, p.date_fin, m.immatriculation
             FROM panne p
             JOIN moto m ON m.id = p.id_moto'
        )->fetchAll();

        $jours = [];

        foreach ($pannes as $p) {
            $d = new \DateTime($p['date_debut']);
            $fin = new \DateTime($p['date_fin']);

            while ($d <= $fin) {
                $mois = $d->format('Y-m');

                $jours[$mois][$p['immatriculation']] =
                    ($jours[$mois][$p['immatriculation']] ?? 0) + 1;

                $d->modify('+1 day');
            }
        }

        ksort($jours);
        $res = [];

        foreach ($jours as $mois => $motos) {
            ksort($motos);

            foreach ($motos as $immat => $nb) {
                $res[] = [
                    'mois' => $mois,
                    'immatriculation' => $immat,
                    'jours' => $nb,
                    'taux' => $nb / 25 * 100
                ];
            }
        }

        return $res;
    }
}

