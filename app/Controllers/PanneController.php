<?php
namespace App\Controllers;

use App\Models\MotoModel;
use App\Models\PanneModel;
use Flight;

class PanneController
{
    public function index(): void
    {
        Flight::render('pannes', [
            'pannes' => (new PanneModel(Flight::db()))->findAll(),
            'motos' => (new MotoModel(Flight::db()))->findAll()
        ]);
    }

    public function ajouter(): void
    {
        $req = Flight::request()->data;

        $debut = (string) $req->date_debut;
        $fin = (string) $req->date_fin;

        if ($fin < $debut) {
            Flight::halt(400, 'La date de fin doit être postérieure ou égale à la date de début.');
            return;
        }

        (new PanneModel(Flight::db()))->ajouter(
            (int) $req->id_moto,
            $debut,
            $fin
        );

        Flight::redirect('/pannes');
    }

    public function disponibles(): void
    {
        $date = (string) ($_GET['date'] ?? '');

        Flight::render('disponibles', [
            'date' => $date,
            'motos' => $date !== ''
                ? (new MotoModel(Flight::db()))->disponibles($date)
                : []
        ]);
    }

    public function tauxPannes(): void
    {
        Flight::render('taux_pannes', [
            'taux' => (new MotoModel(Flight::db()))->tauxPannes()
        ]);
    }
}

