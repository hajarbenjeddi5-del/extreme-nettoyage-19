<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AboutController;
use App\Controllers\ServiceController;
use App\Controllers\GalleryController;
use App\Controllers\TestimonialController;
use App\Controllers\ContactController;
use App\Controllers\QuoteController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ServiceAdminController;
use App\Controllers\Admin\GalleryAdminController;
use App\Controllers\Admin\TestimonialAdminController;
use App\Controllers\Admin\QuoteAdminController;
use App\Controllers\Admin\ContactAdminController;
use App\Controllers\Admin\UserAdminController;
use App\Controllers\Admin\SettingsController;

$router = new Router();

// ---- Site public ----------------------------------------------------
$router->get('/', [HomeController::class, 'index']);
$router->get('/a-propos', [AboutController::class, 'index']);

$router->get('/services', [ServiceController::class, 'index']);
$router->get('/services/{slug}', [ServiceController::class, 'show']);

$router->get('/galerie', [GalleryController::class, 'index']);
$router->get('/temoignages', [TestimonialController::class, 'index']);

$router->get('/contact', [ContactController::class, 'index']);
$router->post('/contact', [ContactController::class, 'store']);

$router->get('/devis', [QuoteController::class, 'index']);
$router->post('/devis', [QuoteController::class, 'store']);
$router->get('/devis/merci', [QuoteController::class, 'thankYou']);

// ---- Espace administrateur --------------------------------------------
$router->get('/admin/connexion', [AuthController::class, 'showLogin']);
$router->post('/admin/connexion', [AuthController::class, 'login']);
$router->get('/admin/mot-de-passe-oublie', [AuthController::class, 'showForgotPassword']);
$router->post('/admin/mot-de-passe-oublie', [AuthController::class, 'sendResetLink']);
$router->get('/admin/deconnexion', [AuthController::class, 'logout']);

$router->get('/admin', [DashboardController::class, 'index']);

$router->get('/admin/services', [ServiceAdminController::class, 'index']);
$router->get('/admin/services/creer', [ServiceAdminController::class, 'create']);
$router->post('/admin/services', [ServiceAdminController::class, 'store']);
$router->get('/admin/services/{id}/modifier', [ServiceAdminController::class, 'edit']);
$router->post('/admin/services/{id}', [ServiceAdminController::class, 'update']);
$router->post('/admin/services/{id}/supprimer', [ServiceAdminController::class, 'destroy']);

$router->get('/admin/galerie', [GalleryAdminController::class, 'index']);
$router->post('/admin/galerie', [GalleryAdminController::class, 'store']);
$router->post('/admin/galerie/{id}/supprimer', [GalleryAdminController::class, 'destroy']);

$router->get('/admin/temoignages', [TestimonialAdminController::class, 'index']);
$router->post('/admin/temoignages', [TestimonialAdminController::class, 'store']);
$router->post('/admin/temoignages/{id}/supprimer', [TestimonialAdminController::class, 'destroy']);

$router->get('/admin/devis', [QuoteAdminController::class, 'index']);
$router->get('/admin/devis/{id}', [QuoteAdminController::class, 'show']);
$router->post('/admin/devis/{id}/statut', [QuoteAdminController::class, 'updateStatus']);

$router->get('/admin/messages', [ContactAdminController::class, 'index']);
$router->post('/admin/messages/{id}/lu', [ContactAdminController::class, 'markAsRead']);

$router->get('/admin/utilisateurs', [UserAdminController::class, 'index']);
$router->post('/admin/utilisateurs', [UserAdminController::class, 'store']);

$router->get('/admin/parametres', [SettingsController::class, 'index']);
$router->post('/admin/parametres', [SettingsController::class, 'update']);
