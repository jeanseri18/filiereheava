<?php

namespace App\Models\Concerns;

use App\Enums\DocumentLabelCategory;
use App\Models\DocumentLabelValue;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

trait HasDocumentLabels
{
    public function yearLabel(): BelongsTo
    {
        return $this->belongsTo(DocumentLabelValue::class, 'label_year_id');
    }

    public function typeLabel(): BelongsTo
    {
        return $this->belongsTo(DocumentLabelValue::class, 'label_type_id');
    }

    public function projectLabel(): BelongsTo
    {
        return $this->belongsTo(DocumentLabelValue::class, 'label_project_id');
    }

    public function serviceLabel(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'label_service_id');
    }

    public function sectorLabel(): BelongsTo
    {
        return $this->belongsTo(DocumentLabelValue::class, 'label_sector_id');
    }

    public static function labelRelations(): array
    {
        return array_map(fn (DocumentLabelCategory $category) => $category->relation(), DocumentLabelCategory::cases());
    }

    public function labelNames(): array
    {
        $source = $this->labelSource();
        $labels = [];

        foreach (DocumentLabelCategory::cases() as $category) {
            $value = $source->{$category->relation()};
            if ($value) {
                $labels[$category->title()] = $category === DocumentLabelCategory::Service ? $value->nom : $value->name;
            }
        }

        return $labels;
    }

    public function classified(): bool
    {
        $source = $this->labelSource();

        return $source->label_year_id !== null && $source->label_type_id !== null && $source->label_service_id !== null;
    }

    public function labelOptions(): Collection
    {
        $source = $this->labelSource();

        return collect(DocumentLabelCategory::cases())->mapWithKeys(fn (DocumentLabelCategory $category) => [
            $category->value => DocumentLabelValue::options($category, $source->{$category->field()}),
        ]);
    }

    public function labelSource(): Model
    {
        return $this;
    }
}
