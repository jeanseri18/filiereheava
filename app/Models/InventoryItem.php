<?php

namespace App\Models;

use App\Enums\InventoryScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sector_code', 'type_code', 'designation', 'scope', 'category', 'subcategory', 'quantity', 'condition',
        'custodian', 'brand_model', 'serial_number', 'registration', 'notes',
    ];

    protected $casts = ['quantity' => 'integer', 'lot_quantity' => 'integer', 'scope' => InventoryScope::class];

    public function code(): ?string
    {
        if (! $this->exists || $this->quantity !== 1) {
            return null;
        }

        return $this->sector_code.$this->type_code.'-'.$this->codeSuffix();
    }

    public function codeSuffix(): string
    {
        return str_pad((string) $this->getKey(), 4, '0', STR_PAD_LEFT);
    }

    public function scopeFiltered(Builder $query, array $filters): Builder
    {
        foreach (['scope', 'sector_code', 'type_code', 'category', 'condition'] as $field) {
            if (filled($filters[$field] ?? null)) {
                $query->where($field, $filters[$field]);
            }
        }

        $review = $filters['review'] ?? null;
        if ($review === 'quantity') {
            $query->where(fn (Builder $query) => $query->whereNull('quantity')->orWhere('quantity', 0));
        }
        if ($review === 'type') {
            $query->whereNull('type_code');
        }

        if (filled($filters['q'] ?? null)) {
            $term = $filters['q'];
            if (preg_match('/^([A-Z]{2}[0-9]{2}|ADMIN)([A-Z][A-Z0-9]{1,9})?-([0-9]{1,18})$/', strtoupper($term), $parts)) {
                return $query->whereKey((int) $parts[3])->where('quantity', 1)->where('sector_code', $parts[1])
                    ->where('type_code', $parts[2] === '' ? null : $parts[2]);
            }

            $query->where(function (Builder $query) use ($term) {
                $pattern = '%'.$term.'%';
                foreach (['designation', 'subcategory', 'brand_model', 'custodian', 'serial_number', 'registration', 'sector_code', 'type_code'] as $field) {
                    $query->orWhereLike($field, $pattern);
                }
                if (preg_match('/^([A-Z]{2}[0-9]{2}|ADMIN)[ -]?([A-Z0-9]+)$/', strtoupper($term), $parts)) {
                    $query->orWhere(fn (Builder $query) => $query->where('sector_code', $parts[1])->where('type_code', $parts[2]));
                }
            });
        }

        return $query;
    }
}
