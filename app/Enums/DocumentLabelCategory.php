<?php

namespace App\Enums;

enum DocumentLabelCategory: string
{
    case Year = 'year';
    case Type = 'type';
    case Project = 'project';
    case Service = 'service';
    case Sector = 'sector';

    public function title(): string
    {
        return match ($this) {
            self::Year => 'Année',
            self::Type => 'Type',
            self::Project => 'Projet',
            self::Service => 'Service ou département',
            self::Sector => 'Secteur',
        };
    }

    public function field(): string
    {
        return 'label_'.$this->value.'_id';
    }

    public static function fields(): array
    {
        return array_map(fn (self $category) => $category->field(), self::cases());
    }

    public function relation(): string
    {
        return $this->value.'Label';
    }

    public function required(): bool
    {
        return in_array($this, [self::Year, self::Type, self::Service], true);
    }
}
