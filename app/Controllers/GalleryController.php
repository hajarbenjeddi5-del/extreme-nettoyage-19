<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Gallery;
use App\Models\ServiceCategory;
use App\Models\Setting;

class GalleryController extends Controller
{
    public function index(): void
    {
        $galleryModel = new Gallery();
        $categoryModel = new ServiceCategory();
        $settingModel = new Setting();

        $page = max(1, (int) $this->input('page', 1));
        $category = $this->input('categorie', null);

        $result = $galleryModel->paginateActive($page, 12, $category ?: null);

        $this->render('gallery/index', [
            'pageTitle'      => 'Galerie Avant / Après — Extrême Nettoyage 19',
            'metaDesc'       => 'Découvrez nos réalisations en photos : transformations avant/après pour nos interventions de nettoyage classique et extrême à Terrasson-Lavilledieu.',
            'items'          => $result['data'],
            'currentPage'    => $result['page'],
            'totalPages'     => $result['total_pages'],
            'total'          => $result['total'],
            'categories'     => $categoryModel->activeOnes(),
            'activeCategory' => $category,
            'settings'       => $settingModel->allAsMap(),
        ]);
    }
}
