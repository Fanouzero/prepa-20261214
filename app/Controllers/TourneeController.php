<?php
namespace App\Controllers;

use App\Models\LivreurModel;
use App\Models\MotoModel;
use App\Models\TourneeModel;
use Flight;

class TourneeController
{
    public function index(): void
    {
        $livreurModel = new LivreurModel(Flight::db());

        Flight::render('tournees', [
            'tournees' => (new TourneeModel(Flight::db()))->findAll(),
            'motos' => (new MotoModel(Flight::db()))->findAll(),
            'livreurs' => $livreurModel->findAll(),
            'trajets' => $livreurModel->findTrajets(),
        ]);
    }

    //lis les com si tu suis pas 
    public function ajouter(): void
    {
        $req = Flight::request()->data;

        // Le formulaire envoie "2026-12-01T08:00", la base contient "2026-12-01 08:00"
        $debut = str_replace('T', ' ', (string) $req->date_debut);
        $fin = str_replace('T', ' ', (string) $req->date_fin);
        $idLivreur = (int) $req->id_livreur;

        // Le champ trajet contient "idDepot-idZone"
        [$idDepot, $idZone] = explode('-', (string) $req->trajet);

        // La fin doit être postérieure au début
        if ($fin <= $debut) {
            Flight::halt(400, 'La date et l’heure de fin doivent être postérieures au début.');
            return;
        }

        $model = new TourneeModel(Flight::db());

        // Un livreur ne change pas de moto en cours de tournée
        if ($model->chevauche($debut, $fin, $idLivreur)) {
            Flight::halt(400, 'Ce livreur a déjà une tournée sur ce créneau.');
            return;
        }

        $model->ajouter(
            $debut,
            $fin,
            (int) $req->id_moto,
            $idLivreur,
            (int) $idDepot,
            (int) $idZone,
            (float) $req->recette,
            (float) $req->carburant
        );

        Flight::redirect('/');
    }}

