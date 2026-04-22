<?php

use App\Core\Router;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ComicController;
use App\Http\Controllers\API\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\FriendsMiddleware;
use App\Http\Middleware\JWTMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;

/** @var Router $router */

// ── Public ────────────────────────────────────────────────────
$router->post('/login', [AuthController::class, 'login']);

// ── Authenticated (any logged-in user) ───────────────────────
$router->post('/logout', [AuthController::class, 'logout'], [JWTMiddleware::class]);

// ── Friends + admin + super_admin: browse comics ─────────────
$router->get('/comics', [ComicController::class, 'index'], [FriendsMiddleware::class]);
$router->get('/comics/:id', [ComicController::class, 'show'], [FriendsMiddleware::class]);

// ── Admin + super_admin: manage comics ───────────────────────
$router->post('/comics', [ComicController::class, 'store'], [AdminMiddleware::class]);
$router->put('/comics/:id', [ComicController::class, 'update'], [AdminMiddleware::class]);
$router->delete('/comics/:id', [ComicController::class, 'destroy'], [AdminMiddleware::class]);

// ── Admin + super_admin: manage users ────────────────────────
$router->get('/users', [UserController::class, 'index'], [AdminMiddleware::class]);
$router->post('/users', [UserController::class, 'store'], [AdminMiddleware::class]);
$router->put('/users/:id', [UserController::class, 'update'], [AdminMiddleware::class]);
$router->patch('/users/:id/status', [UserController::class, 'toggleStatus'], [AdminMiddleware::class]);
$router->delete('/users/:id', [UserController::class, 'destroy'], [AdminMiddleware::class]);

$router->post('/refresh-token', [AuthController::class, 'refresh'], [JWTMiddleware::class]);

$router->get('/profile', [UserController::class, 'profile'], [JWTMiddleware::class]);
$router->put('/profile', [UserController::class, 'updateProfile'], [JWTMiddleware::class]);
