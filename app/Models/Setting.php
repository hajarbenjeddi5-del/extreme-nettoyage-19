<?php

namespace App\Models;

use App\Core\Model;

class Setting extends Model
{
    protected string $table = 'settings';

    /**
     * Retourne tous les paramètres sous forme de tableau associatif clé => valeur.
     * Utilisé par le layout pour afficher téléphone, WhatsApp, adresse, etc.
     */
    public function allAsMap(): array
    {
        $rows = $this->all();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    }

    public function get(string $key, string $default = ''): string
    {
        $row = $this->findBy('setting_key', $key);
        return $row ? $row['setting_value'] : $default;
    }
}
