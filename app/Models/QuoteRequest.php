<?php

namespace App\Models;

use App\Core\Model;

class QuoteRequest extends Model
{
    protected string $table = 'quote_requests';

    /**
     * Génère une référence unique du type DEV-2026-00001.
     */
    public function generateReference(): string
    {
        $year = date('Y');
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM quote_requests WHERE reference LIKE :pattern"
        );
        $stmt->execute(['pattern' => "DEV-{$year}-%"]);
        $count = (int) $stmt->fetchColumn();

        do {
            $count++;
            $reference = sprintf('DEV-%s-%05d', $year, $count);
            $exists = $this->findBy('reference', $reference);
        } while ($exists);

        return $reference;
    }

    public function addPhoto(int $quoteRequestId, string $filePath, ?string $originalName = null): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO quote_request_photos (quote_request_id, file_path, original_name)
             VALUES (:qid, :path, :name)"
        );
        $stmt->execute([
            'qid'  => $quoteRequestId,
            'path' => $filePath,
            'name' => $originalName,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
