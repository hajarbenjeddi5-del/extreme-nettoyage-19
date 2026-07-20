<?php

namespace App\Models;

use App\Core\Model;

class Testimonial extends Model
{
    protected string $table = 'testimonials';

    public function activeOnes(int $limit = 9): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM testimonials WHERE is_active = 1
             ORDER BY is_featured DESC, display_order ASC LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Témoignages actifs paginés, avec le titre du service lié le cas échéant,
     * pour la page dédiée /temoignages.
     */
    public function paginateActive(int $page = 1, int $perPage = 9): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $stmt = $this->db->prepare(
            "SELECT t.*, s.title AS service_title, s.slug AS service_slug
             FROM testimonials t
             LEFT JOIN services s ON s.id = t.service_id
             WHERE t.is_active = 1
             ORDER BY t.is_featured DESC, t.display_order ASC, t.id DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll();

        $total = (int) $this->db->query(
            "SELECT COUNT(*) FROM testimonials WHERE is_active = 1"
        )->fetchColumn();

        return [
            'data'        => $data,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public function averageRating(): float
    {
        $avg = $this->db->query(
            "SELECT AVG(rating) FROM testimonials WHERE is_active = 1"
        )->fetchColumn();
        return $avg ? round((float) $avg, 1) : 5.0;
    }
}
