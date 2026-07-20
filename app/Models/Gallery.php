<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Gallery extends Model
{
    protected string $table = 'gallery';

    /**
     * Réalisations actives, avec le nom de la catégorie associée,
     * paginées et filtrables par catégorie.
     */
    public function paginateActive(int $page = 1, int $perPage = 12, ?string $categorySlug = null): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $where = 'WHERE g.is_active = 1';
        $params = [];
        if ($categorySlug) {
            $where .= ' AND c.slug = :slug';
            $params['slug'] = $categorySlug;
        }

        $sql = "SELECT g.*, c.name AS category_name, c.slug AS category_slug
                FROM gallery g
                LEFT JOIN service_categories c ON c.id = g.category_id
                {$where}
                ORDER BY g.display_order ASC, g.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll();

        $countSql = "SELECT COUNT(*) FROM gallery g
                     LEFT JOIN service_categories c ON c.id = g.category_id
                     {$where}";
        $countStmt = $this->db->prepare($countSql);
        foreach ($params as $key => $value) {
            $countStmt->bindValue(':' . $key, $value);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        return [
            'data'        => $data,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }
}
