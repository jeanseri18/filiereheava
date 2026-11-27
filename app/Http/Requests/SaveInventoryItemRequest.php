<?php

namespace App\Http\Requests;

use App\Enums\InventoryScope;
use App\Models\InventoryItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveInventoryItemRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['sector_code', 'type_code'] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $this->merge([$field => strtoupper($value)]);
            }
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->can('manage-inventory') === true;
    }

    public function rules(): array
    {
        $item = $this->route('item');
        $needsConfirmation = $item instanceof InventoryItem && $item->quantity !== 1;

        return [
            'sector_code' => ['required', 'string', Rule::exists('inventory_sectors', 'code')],
            'type_code' => ['nullable', 'string', Rule::exists('inventory_types', 'code')],
            'designation' => ['required', 'string', 'max:255'],
            'scope' => ['nullable', Rule::enum(InventoryScope::class)],
            'category' => ['required', 'string', 'max:100'],
            'subcategory' => ['nullable', 'string', 'max:100'],
            'quantity' => $needsConfirmation ? ['nullable', 'integer', Rule::in([0, 1])] : ['sometimes', 'required', 'integer', Rule::in([1])],
            'condition' => ['nullable', 'string', 'max:100'],
            'custodian' => ['nullable', 'string', 'max:255'],
            'brand_model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'registration' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sector_code' => 'secteur', 'type_code' => 'type de matériel', 'designation' => 'désignation',
            'scope' => 'périmètre', 'category' => 'catégorie', 'subcategory' => 'sous-catégorie', 'quantity' => 'quantité',
            'condition' => 'état', 'custodian' => 'responsable', 'brand_model' => 'marque / modèle',
            'serial_number' => 'numéro de série', 'registration' => 'immatriculation', 'notes' => 'observations',
        ];
    }
}
