<?php

namespace App\Http\Requests;

use App\Enums\DocumentLabelCategory;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveDocumentRequest extends FormRequest
{
    public const FILE_RULES = ['file', 'mimes:pdf,doc,docx,txt,ppt,pptx,xls,xlsx,png,jpg,jpeg', 'max:200048'];

    public function authorize(): bool
    {
        $document = $this->route('document');

        return $document instanceof Document
            ? $this->user()?->can('update', $document) === true
            : $this->user() !== null;
    }

    public function rules(): array
    {
        $rules = [
            'nom' => ['required', 'string', 'max:255'],
            'type_doc' => ['nullable', Rule::in(['document', 'courrier entrant', 'courrier sortant'])],
            'type_share' => ['required', Rule::in(['public', 'privé', 'groupe'])],
            'users' => ['sometimes', 'array'],
            'users.*' => ['integer', 'distinct', 'exists:users,id'],
            'groups' => ['sometimes', 'array'],
            'groups.*' => ['integer', 'distinct', 'exists:share_groups,id'],
            'files' => ['sometimes', 'array'],
            'files.*' => ['required', ...self::FILE_RULES],
            'file_url' => ['nullable', ...self::FILE_RULES],
        ];

        return $rules + self::labelRules($this->route('document'));
    }

    public static function labelRules(?Model $source = null, bool $require = true): array
    {
        $rules = [];

        foreach (DocumentLabelCategory::cases() as $category) {
            $service = $category === DocumentLabelCategory::Service;
            $field = $category->field();
            $current = $source?->{$field};
            $exists = Rule::exists($service ? 'services' : 'document_label_values', 'id')
                ->where(function (Builder $query) use ($category, $service, $current) {
                    if (! $service) {
                        $query->where('category', $category->value);
                    }

                    $query->where(function (Builder $query) use ($service, $current) {
                        $query->where($service ? 'is_document_label_active' : 'is_active', true);
                        if ($current !== null) {
                            $query->orWhere('id', $current);
                        }
                    });
                });

            $rules[$field] = [$require && $category->required() ? 'required' : 'nullable', 'integer', $exists];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return ['nom' => 'nom du dossier', 'files.*' => 'fichier', 'file_url' => 'fichier'] + self::labelAttributes();
    }

    public static function labelAttributes(): array
    {
        return collect(DocumentLabelCategory::cases())->mapWithKeys(fn (DocumentLabelCategory $category) => [
            $category->field() => $category->title(),
        ])->all();
    }

    public function messages(): array
    {
        return [
            'required' => 'Le champ « :attribute » est obligatoire.',
            'label_*.exists' => 'Choisissez une valeur active pour « :attribute ».',
            'files.*.mimes' => 'Ce format de fichier n’est pas pris en charge.',
        ];
    }
}
