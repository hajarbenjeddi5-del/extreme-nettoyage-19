<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Testimonial;
use App\Models\Setting;

class TestimonialController extends Controller
{
    public function index(): void
    {
        $testimonialModel = new Testimonial();
        $settingModel = new Setting();

        $page = max(1, (int) $this->input('page', 1));
        $result = $testimonialModel->paginateActive($page, 9);

        $this->render('testimonials/index', [
            'pageTitle'   => 'Témoignages Clients — Extrême Nettoyage 19',
            'metaDesc'    => 'Découvrez les avis de nos clients particuliers et professionnels sur nos prestations de nettoyage classique et extrême à Terrasson-Lavilledieu.',
            'testimonials'=> $result['data'],
            'currentPage' => $result['page'],
            'totalPages'  => $result['total_pages'],
            'total'       => $result['total'],
            'avgRating'   => $testimonialModel->averageRating(),
            'settings'    => $settingModel->allAsMap(),
        ]);
    }
}
