<?php

use App\Controllers\AuthController;
use App\Controllers\TourneeController;
use App\Middlewares\AuthMiddleware;

// Routes publiques
Flight::route('GET /login', [AuthController::class, 'showLogin']);
Flight::route('POST /login', [AuthController::class, 'login']);
Flight::route('GET /logout', [AuthController::class, 'logout']);

// Routes protegees
Flight::group('', function () {
    Flight::route('GET /', [TourneeController::class, 'index']);
    Flight::route('POST /tournee/ajouter', [TourneeController::class, 'ajouter']);
}, [new AuthMiddleware()]);
