<?php

namespace App\Models;

use App\Enums\DocumentLabelCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DocumentLabelValue extends Model
{
    protected $fillable = ['category', 'name', 'normalized_name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public static function normalize(string $name): string
    {
        return Str::lower(Str::squish($name));
    }

    public static function options(DocumentLabelCategory $category, ?int $current = null, bool $includeInactive = false): Collection
    {
        $service = $category === DocumentLabelCategory::Service;
        $name = $service ? 'nom' : 'name';
        $active = $service ? 'is_document_label_active' : 'is_active';

        $query = $service ? Service::query() : static::query()->where('category', $category->value);

        if (! $includeInactive) {
            $query->where(function (Builder $query) use ($active, $current) {
                $query->where($active, true)->when($current, fn (Builder $query) => $query->orWhere('id', $current));
            });
        }

        return $query->orderBy($name, $category === DocumentLabelCategory::Year ? 'desc' : 'asc')
            ->get(['id', $name, $active])
            ->map(fn (Model $value) => [
                'id' => $value->id,
                'name' => $value->{$name},
                'active' => (bool) $value->{$active},
            ]);
    }
}
