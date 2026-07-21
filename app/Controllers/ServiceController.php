<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;

class ServiceController extends Controller
{
    public function index(): void
    {
        $serviceModel = new Service();
        $categoryModel = new ServiceCategory();
        $settingModel = new Setting();

        $this->render('services/index', [
            'pageTitle'  => 'Nos Services — Extrême Nettoyage 19',
            'metaDesc'   => 'Nettoyage classique (maison, bureaux, vitres) et nettoyage extrême (Diogène, insalubrité, sinistres)à Terrasson-Lavilledieu. Devis gratuit sous 24h.',
            'services'   => $serviceModel->allWithCategory(),
            'categories' => $categoryModel->activeOnes(),
            'settings'   => $settingModel->allAsMap(),
        ]);
    }

    public function show(string $slug): void
    {
        $serviceModel = new Service();
        $settingModel = new Setting();

        $service = $serviceModel->findBySlugWithCategory($slug);

        if (!$service) {
            http_response_code(404);
            $this->render('services/not-found', [
                'pageTitle' => 'Service introuvable — Extrême Nettoyage 19',
                'settings'  => $settingModel->allAsMap(),
            ]);
            return;
        }

        $related = $serviceModel->relatedTo((int) $service['category_id'], (int) $service['id'], 3);

        $this->render('services/show', [
            'pageTitle' => ($service['meta_title'] ?: $service['title']) . ' — Extrême Nettoyage 19',
            'metaDesc'  => $service['meta_description'] ?: $service['short_description'],
            'service'   => $service,
            'related'   => $related,
            'settings'  => $settingModel->allAsMap(),
        ]);
    }
}
