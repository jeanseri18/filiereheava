<?php

namespace App\Http\Controllers;

use App\Enums\InventoryScope;
use App\Http\Requests\SaveInventoryItemRequest;
use App\Models\InventoryItem;
use App\Support\InventoryReference;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $scope = isset($filters['scope']) ? InventoryScope::from($filters['scope']) : null;
        $scopeCounts = InventoryItem::query()->filtered(Arr::except($filters, ['scope']))
            ->groupBy('scope')->toBase()->selectRaw('scope, COUNT(*) AS total')->pluck('total', 'scope');
        $query = InventoryItem::query()->filtered($filters);
        $counts = (clone $query)->toBase()->selectRaw('COUNT(*) AS records, COUNT(DISTINCT sector_code) AS sectors,
            COUNT(CASE WHEN quantity = 1 THEN 1 END) AS devices,
            COUNT(CASE WHEN quantity IS NULL OR quantity = 0 THEN 1 END) AS unconfirmed')->first();
        $items = $query->latest('id')->paginate(25)->withQueryString();

        return view('inventory.index', $this->options() + compact('items', 'filters', 'counts', 'scope', 'scopeCounts'));
    }

    public function create(Request $request)
    {
        $options = $request->validate(['scope' => ['nullable', Rule::enum(InventoryScope::class)]]);
        $scope = isset($options['scope']) ? InventoryScope::from($options['scope']) : null;
        $item = new InventoryItem([
            'category' => $scope === InventoryScope::It ? 'Matériel informatique' : null,
            'quantity' => 1,
            'scope' => $scope,
        ]);

        return view('inventory.form', $this->options() + compact('item'));
    }

    public function store(SaveInventoryItemRequest $request)
    {
        $data = $request->validated();
        $data['scope'] ??= InventoryScope::fromEquipment($data);
        $item = InventoryItem::create(['quantity' => 1] + $data);

        return redirect()->route('inventory.show', $item)->with('success', 'Matériel ajouté à l’inventaire.');
    }

    public function show(InventoryItem $item)
    {
        return view('inventory.show', $this->options() + compact('item'));
    }

    public function edit(InventoryItem $item)
    {
        return view('inventory.form', $this->options() + compact('item'));
    }

    public function update(SaveInventoryItemRequest $request, InventoryItem $item)
    {
        $data = $request->validated();
        DB::transaction(function () use ($item, $data) {
            $current = InventoryItem::query()->lockForUpdate()->findOrFail($item->id);
            if ($current->quantity === 1) {
                unset($data['quantity']);
            }
            if (array_key_exists('scope', $data) && $data['scope'] === null) {
                $data['scope'] = InventoryScope::fromEquipment(array_replace($current->getAttributes(), $data));
            }
            $current->update($data);
        }, 3);

        return redirect()->route('inventory.show', $item)->with('success', 'Fiche mise à jour.');
    }

    public function destroy(InventoryItem $item)
    {
        $item->delete();

        return redirect()->route('inventory.index')->with('success', 'Matériel retiré de l’inventaire.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $sectors = DB::table('inventory_sectors')->pluck('name', 'code');

        return response()->streamDownload(function () use ($filters, $sectors) {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Secteur', 'Catégorie', 'Sous-catégorie', 'Désignation normalisée', 'Quantité', 'État',
                'Responsable', 'Marque / Modèle', 'N°SERIE', 'IMMATRICULATION', 'Observations',
                'CODE SECTEUR', 'CODE MAT', 'CODIFICATION', 'N° de fiche', 'Quantité du lot d’origine',
                'N° de série du lot', 'Immatriculation du lot', 'Périmètre',
            ], ';', escape: '');

            foreach (InventoryItem::query()->filtered($filters)->lazyById() as $item) {
                $row = [
                    $sectors[$item->sector_code], $item->category, $item->subcategory, $item->designation,
                    $item->quantity, $item->condition, $item->custodian, $item->brand_model, $item->serial_number,
                    $item->registration, $item->notes, $item->sector_code, $item->type_code, $item->code(), $item->id,
                    $item->lot_quantity, $item->lot_serial_number, $item->lot_registration, $item->scope->label(),
                ];
                $row = array_map(static function ($value) {
                    if (is_string($value) && preg_match('/^(?:[\x00-\x20]*[=+@-]|[\t\r\n])/', $value)) {
                        return "'".$value;
                    }

                    return $value;
                }, $row);
                fputcsv($output, $row, ';', escape: '');
            }
            fclose($output);
        }, 'inventaire-general.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function options(): array
    {
        return [
            'sectors' => DB::table('inventory_sectors')->orderBy('name')->pluck('name', 'code'),
            'types' => DB::table('inventory_types')->orderBy('name')->pluck('name', 'code'),
            'categories' => InventoryItem::query()->distinct()->orderBy('category')->pluck('category'),
            'conditions' => collect(InventoryReference::CONDITIONS)
                ->merge(InventoryItem::query()->whereNotNull('condition')->distinct()->pluck('condition'))->unique(),
        ];
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'scope' => ['nullable', Rule::enum(InventoryScope::class)],
            'q' => ['nullable', 'string', 'max:150'],
            'sector_code' => ['nullable', 'string', 'max:5'],
            'type_code' => ['nullable', 'string', 'max:10'],
            'category' => ['nullable', 'string', 'max:100'],
            'condition' => ['nullable', 'string', 'max:100'],
            'review' => ['nullable', Rule::in(['type', 'quantity'])],
        ]);
    }
}
