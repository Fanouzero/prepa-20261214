<?php

use App\Controllers\AuthController;
use App\Controllers\TourneeController;
use App\Controllers\PanneController;
use App\Middlewares\AuthMiddleware;

// Routes publiques
Flight::route('GET /login', [AuthController::class, 'showLogin']);
Flight::route('POST /login', [AuthController::class, 'login']);
Flight::route('GET /logout', [AuthController::class, 'logout']);

// Routes protegees
Flight::group('', function () {
    Flight::route('GET /', [TourneeController::class, 'index']);
    Flight::route('POST /tournee/ajouter', [TourneeController::class, 'ajouter']);

    Flight::route('GET /pannes', [PanneController::class, 'index']);
    Flight::route('POST /pannes/ajouter', [PanneController::class, 'ajouter']);

    Flight::route('GET /disponibles', [PanneController::class, 'disponibles']);
    Flight::route('GET /taux-pannes', [PanneController::class, 'tauxPannes']);

}, [new AuthMiddleware()]);
