<?php

namespace App\Enums;

use App\Support\InventoryReference;

enum InventoryScope: string
{
    case It = 'informatique';
    case Other = 'autres';
    case Review = 'a-verifier';

    public function label(): string
    {
        return match ($this) {
            self::It => 'Informatique',
            self::Other => 'Autres matériels',
            self::Review => 'Périmètre à vérifier',
        };
    }

    public static function fromEquipment(array $data): self
    {
        $category = InventoryReference::normalize($data['category'] ?? null);
        if (isset(InventoryReference::TYPES[$data['type_code'] ?? ''])
            || in_array($category, ['MATERIEL INFORMATIQUE', 'AUTRES MATERIELS INFORMATIQUE'], true)) {
            return self::It;
        }

        $name = InventoryReference::normalize($data['designation'] ?? null);
        $subcategory = InventoryReference::normalize($data['subcategory'] ?? null);

        return match ($category) {
            'MATERIEL ROULANT' => self::Other,
            'MATERIEL DE BUREAU' => $name !== 'MATERIEL DE BUREAU' && (
                str_starts_with($subcategory, 'CHAISES')
                || in_array($subcategory, ['MOBILIER', 'TABLES DE REUNION'], true)
                || $name === 'ARBRE DE NOEL'
                || preg_match('/^(CLIMATISEUR|CIMATISEUR|SPLIT|VENTILATEUR)/', $name)
            ) ? self::Other : self::Review,
            'INSTALLATIONS TECHNIQUES' => preg_match('/\b(HUMIDIMETRE|BALANCE|SECHOIR|BACHE)/', $name)
                ? self::Other : self::Review,
            'EQUIPEMENTS' => $subcategory === 'ELECTROMENAGER'
                && ! in_array($name, ['', 'SUPPORTS', 'COLLIERS', 'GOUTTIERES'], true) ? self::Other : self::Review,
            default => self::Review,
        };
    }
}
