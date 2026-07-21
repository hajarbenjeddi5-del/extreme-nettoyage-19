<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Setting;
use App\Models\Testimonial;

class AboutController extends Controller
{
    public function index(): void
    {
        $settingModel = new Setting();
        $testimonialModel = new Testimonial();

        $this->render('about/index', [
            'pageTitle'  => 'À propos — Extrême Nettoyage 19',
            'metaDesc'   => 'Découvrez Extrême Nettoyage 19 : notre histoire, nos valeurs et notre équipe spécialisée en nettoyage classique et nettoyage extrême à Terrasson-Lavilledieu.',
            'settings'   => $settingModel->allAsMap(),
            'avgRating'  => $testimonialModel->averageRating(),
        ]);
    }
}
