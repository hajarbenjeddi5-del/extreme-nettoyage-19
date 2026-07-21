<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index(): void
    {
        $serviceModel = new Service();
        $testimonialModel = new Testimonial();
        $settingModel = new Setting();

        $this->render('home/index', [
            'pageTitle'   => 'Extrême Nettoyage 19 — Propreté Extrême, Résultat Maximum',
            'metaDesc'    => 'Entreprise de nettoyage professionnel à Terrasson-Lavilledieu : nettoyage classique et nettoyage extrême (Diogène, insalubrité, sinistres). Devis gratuit sous 24h.',
            'services'    => $serviceModel->featured(8),
            'testimonials'=> $testimonialModel->activeOnes(6),
            'settings'    => $settingModel->allAsMap(),
            'csrfToken'   => $this->csrfToken(),
        ]);
    }
}
