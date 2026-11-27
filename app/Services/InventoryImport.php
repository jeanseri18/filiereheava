<?php

namespace App\Services;

use App\Enums\InventoryScope;
use App\Models\InventoryItem;
use App\Support\InventoryReference;
use App\Support\InventoryUnits;
use App\Support\InventoryWorkbook;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class InventoryImport
{
    private const MAX_RECORDS = 10_000;

    public function __construct(private InventoryWorkbook $workbook) {}

    public function read(string $path, string $name): array
    {
        $sectors = DB::table('inventory_sectors')->pluck('code', 'name')
            ->mapWithKeys(fn (string $code, string $name) => [InventoryReference::normalize($name) => $code])->all();
        $sectors['SIKENSI'] = 'ST16';
        $types = DB::table('inventory_types')->pluck('name', 'code')->all();
        $conditions = array_combine(array_map(InventoryReference::normalize(...), InventoryReference::CONDITIONS), InventoryReference::CONDITIONS);
        $stats = ['rows' => 0, 'records' => 0, 'units' => 0, 'corrected_sectors' => 0, 'corrected_types' => 0, 'no_type' => 0, 'no_quantity' => 0, 'blank' => 0];
        $rows = $occurrences = $issues = $corrections = [];

        foreach ($this->workbook->rows($path) as $line => $cells) {
            if (! array_intersect_key($cells, array_flip(range('B', 'M')))) {
                $stats['blank']++;

                continue;
            }
            if ($stats['rows'] + count($issues) >= self::MAX_RECORDS) {
                throw new InvalidArgumentException('Le classeur dépasse 10 000 lignes de matériel.');
            }

            $sectorName = InventoryReference::normalize($cells['A'] ?? null);
            $sourceSector = strtoupper($cells['L'] ?? '');
            $sector = $sectors[$sectorName] ?? null;
            if ($sector === null && in_array($sectorName, $sectors, true)) {
                $sector = $sectorName;
            }
            if ($sector === null && in_array($sourceSector, $sectors, true)) {
                $sector = $sourceSector;
            }
            if (! $sector || ! isset($cells['D'])) {
                $issues[] = "Ligne {$line} · secteur inconnu ou désignation manquante.";

                continue;
            }

            $quantity = $cells['E'] ?? null;
            if ($quantity !== null && (! preg_match('/^\d+(?:\.0+)?$/', $quantity) || (float) $quantity > self::MAX_RECORDS)) {
                $issues[] = "Ligne {$line} · la quantité doit être un entier entre 0 et 10 000.";

                continue;
            }

            $records = max(1, (int) $quantity);
            if ($stats['records'] + $records > self::MAX_RECORDS) {
                throw new InvalidArgumentException('Ce classeur générerait plus de 10 000 fiches individuelles. Importe-le par secteur.');
            }

            $sourceType = strtoupper($cells['M'] ?? '');
            $type = $this->type($cells, $sourceType, $types);
            $condition = InventoryReference::normalize($cells['F'] ?? null);
            $data = [
                'sector_code' => $sector, 'type_code' => $type, 'designation' => $cells['D'],
                'category' => $cells['B'] ?? 'Non renseignée', 'subcategory' => $cells['C'] ?? null,
                'quantity' => $quantity === null ? null : (int) $quantity,
                'condition' => $condition === '' ? null : ($conditions[$condition] ?? $cells['F']),
                'custodian' => $cells['G'] ?? null, 'brand_model' => $cells['H'] ?? null,
                'serial_number' => $cells['I'] ?? null, 'registration' => $cells['J'] ?? null,
                'notes' => $cells['K'] ?? null, 'source_sector_code' => $cells['L'] ?? null,
                'source_type_code' => $cells['M'] ?? null, 'source_code' => $cells['N'] ?? null,
            ];
            if ($this->hasLongValues($data)) {
                $issues[] = "Ligne {$line} · un champ dépasse la longueur autorisée.";

                continue;
            }

            $fingerprint = hash('sha256', json_encode(Arr::except($data, ['type_code']), JSON_THROW_ON_ERROR));
            $occurrence = $occurrences[$fingerprint] = ($occurrences[$fingerprint] ?? 0) + 1;
            $rows[] = $data + [
                'source_key' => hash('sha256', $fingerprint.'-'.$occurrence),
                'source_name' => Str::limit(basename($name), 255, ''),
                'source_row' => $line,
            ];
            $stats['rows']++;
            $stats['records'] += $records;
            $stats['units'] += (int) $quantity;
            $stats['no_type'] += $type === null ? (int) $quantity : 0;
            $stats['no_quantity'] += (int) ($quantity === null);

            if ($sourceSector !== '' && $sourceSector !== $sector) {
                $stats['corrected_sectors']++;
                $corrections[$sector][$sourceSector] = ($corrections[$sector][$sourceSector] ?? 0) + 1;
            }
            $stats['corrected_types'] += (int) ($sourceType !== '' && $type !== null && $sourceType !== $type);
        }

        if ($rows === [] && $issues === []) {
            $issues[] = 'La feuille ne contient aucune fiche de matériel.';
        }

        return compact('rows', 'stats', 'issues', 'corrections');
    }

    public function save(array $rows): array
    {
        return DB::transaction(function () use ($rows) {
            $created = 0;
            $skipped = 0;
            foreach ($rows as $row) {
                $row['scope'] = InventoryScope::fromEquipment($row)->value;
                $item = InventoryItem::unguarded(fn () => InventoryItem::withTrashed()
                    ->firstOrCreate(['source_key' => $row['source_key']], InventoryUnits::first($row)));
                if ($item->wasRecentlyCreated) {
                    $created += 1 + InventoryUnits::insertRemaining($item->getAttributes());
                } else {
                    $skipped++;
                }
            }

            return compact('created', 'skipped');
        }, 3);
    }

    private function type(array $cells, string $source, array $types): ?string
    {
        $name = InventoryReference::normalize($cells['D'] ?? null);
        $subcategory = InventoryReference::normalize($cells['C'] ?? null);
        $explicit = match (true) {
            str_contains($name, 'TELEPHONE FIXE') => 'TFD',
            str_contains($name, 'TABLETT') => 'TAP',
            preg_match('/\bTELEPHONES? (PORT|POTAT)/', $name) === 1 => 'TEP',
            preg_match('/\bORDIN[A-Z]+ PORTABLES?\b/', $name) === 1 => 'ORP',
            str_contains($name, 'UNITE CENTRALE') && ! str_contains($name, 'ORDINATEUR') => 'UC',
            preg_match('/\bORDIN[A-Z]+ (DE )?BUREAU\b/', $name) === 1 && ! str_contains($name, 'UNITE CENTRAL') => 'ORB',
            str_contains($name, 'ECRAN') && ! str_contains($name, 'ORDINATEUR BUREAU COMPLET') => 'ECH',
            str_starts_with($subcategory, 'SOURIS') => 'SOU',
            str_starts_with($subcategory, 'CLAVIER') => 'CLA',
            str_starts_with($subcategory, 'PHOTOCOP') && ! str_contains($name, 'DESKJET') => 'PHO',
            str_starts_with($subcategory, 'IMPRIMANTE') => 'IMP',
            str_starts_with($subcategory, 'TELEPHONE') => 'TEP',
            str_starts_with($subcategory, 'SERVEUR') => 'SERV',
            default => null,
        };

        if ($explicit !== null && isset($types[$explicit])) {
            return $explicit;
        }

        if (isset($types[$source])) {
            return $source;
        }

        foreach ($types as $code => $label) {
            if (InventoryReference::normalize($label) === $name || InventoryReference::normalize($label) === $subcategory) {
                return $code;
            }
        }

        return null;
    }

    private function hasLongValues(array $data): bool
    {
        foreach ($data as $key => $value) {
            $max = match ($key) {
                'category', 'subcategory', 'condition' => 100,
                'notes' => 10000,
                default => 255,
            };

            if (is_string($value) && mb_strlen($value) > $max) {
                return true;
            }
        }

        return false;
    }
}
