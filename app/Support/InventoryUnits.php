<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class InventoryUnits
{
    public static function first(array $row): array
    {
        if (($row['quantity'] ?? 0) <= 1) {
            return $row;
        }

        return array_replace($row, [
            'quantity' => 1,
            'lot_quantity' => $row['quantity'],
            'lot_serial_number' => $row['serial_number'] ?? null,
            'lot_registration' => $row['registration'] ?? null,
            'serial_number' => null,
            'registration' => null,
        ]);
    }

    public static function insertRemaining(array $first): int
    {
        $remaining = ($first['lot_quantity'] ?? 1) - 1;
        $unit = Arr::except($first, ['id', 'source_key']);

        for ($written = 0; $written < $remaining; $written += $batchSize) {
            $batchSize = min(25, $remaining - $written);
            DB::table('inventory_items')->insert(array_fill(0, $batchSize, $unit));
        }

        return $remaining;
    }
}
