<?php

namespace App\Http\Requests;

use App\Enums\DocumentLabelCategory;
use App\Models\DocumentFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveDocumentFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $file = $this->route('file');

        return $file instanceof DocumentFile
            ? $this->user()?->can('update', $file) === true
            : $this->user() !== null;
    }

    public function rules(): array
    {
        $file = $this->route('file');
        $rules = ['document_id' => ['nullable', 'integer', 'exists:documents,id']];

        if (! $file) {
            $rules['files'] = ['required', 'array', 'size:1'];
            $rules['files.*'] = ['required', ...SaveDocumentRequest::FILE_RULES];
        }

        if (blank($this->input('document_id', $file?->document_id))) {
            $rules['type_share'] = ['sometimes', 'required', Rule::in(DocumentFile::SHARING_TYPES)];

            if ($this->input('type_share') === 'privé') {
                $rules['users'] = ['sometimes', 'array'];
                $rules['users.*'] = ['integer', 'distinct', 'exists:users,id'];
            } elseif ($this->input('type_share') === 'groupe') {
                $rules['groups'] = ['required', 'array', 'min:1'];
                $rules['groups.*'] = ['integer', 'distinct', 'exists:share_groups,id'];
            }
        }

        $requireLabels = $file !== null || ! $this->filled('document_id') || $this->hasAny(DocumentLabelCategory::fields());

        return $rules + SaveDocumentRequest::labelRules($file?->labelSource(), $requireLabels);
    }

    public function attributes(): array
    {
        return ['files.*' => 'fichier', 'type_share' => 'type de partage'] + SaveDocumentRequest::labelAttributes();
    }

    public function messages(): array
    {
        return [
            'document_id.exists' => 'Ce dossier est indisponible.',
            'files.required' => 'Choisis un fichier.',
            'files.size' => 'Choisis un seul fichier.',
            'files.*.mimes' => 'Ce format de fichier n’est pas pris en charge.',
            'type_share.in' => 'Choisis Public, Privé ou Groupe.',
            'groups.required' => 'Sélectionne au moins un groupe de partage.',
            'groups.*.exists' => 'Un des groupes sélectionnés est indisponible.',
            'users.*.exists' => 'Un des utilisateurs sélectionnés est indisponible.',
            'required' => 'Le champ « :attribute » est obligatoire.',
            'label_*.exists' => 'Choisis une valeur active pour « :attribute ».',
        ];
    }
}
