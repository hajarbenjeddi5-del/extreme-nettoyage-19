<?php

namespace App\Models;

use App\Core\Model;

class ServiceCategory extends Model
{
    protected string $table = 'service_categories';

    /**
     * Catégories actives, triées par ordre d'affichage.
     */
    public function activeOnes(): array
    {
        return $this->db
            ->query("SELECT * FROM service_categories WHERE is_active = 1 ORDER BY display_order ASC")
            ->fetchAll();
    }

    public function findBySlug(string $slug): array|false
    {
        return $this->findBy('slug', $slug);
    }
}
