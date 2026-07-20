<?php

namespace App\Models;

use App\Core\Model;

class Service extends Model
{
    protected string $table = 'services';

    public function activeByCategory(int $categoryId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM services WHERE category_id = :cat AND is_active = 1 ORDER BY display_order ASC"
        );
        $stmt->execute(['cat' => $categoryId]);
        return $stmt->fetchAll();
    }

    public function findBySlugWithCategory(string $slug): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT s.*, c.name AS category_name, c.slug AS category_slug
             FROM services s
             JOIN service_categories c ON c.id = s.category_id
             WHERE s.slug = :slug AND s.is_active = 1
             LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function allWithCategory(): array
    {
        return $this->db->query(
            "SELECT s.*, c.name AS category_name, c.slug AS category_slug
             FROM services s
             JOIN service_categories c ON c.id = s.category_id
             WHERE s.is_active = 1
             ORDER BY c.display_order ASC, s.display_order ASC"
        )->fetchAll();
    }

    public function relatedTo(int $categoryId, int $excludeId, int $limit = 3): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM services
             WHERE category_id = :cat AND id != :exclude AND is_active = 1
             ORDER BY display_order ASC
             LIMIT :lim"
        );
        $stmt->bindValue(':cat', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':exclude', $excludeId, \PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function featured(int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            "SELECT s.*, c.slug AS category_slug FROM services s
             JOIN service_categories c ON c.id = s.category_id
             WHERE s.is_active = 1
             ORDER BY s.is_featured DESC, s.display_order ASC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
