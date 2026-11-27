<?php

namespace App\Http\Controllers;

use App\Enums\DocumentLabelCategory;
use App\Models\DocumentLabelValue;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DocumentLabelController extends Controller
{
    public function index(DocumentLabelCategory $category = DocumentLabelCategory::Year)
    {
        Gate::authorize('manage-document-labels');

        $values = DocumentLabelValue::options($category, includeInactive: true);

        return view('document-labels.index', compact('category', 'values'));
    }

    public function store(Request $request, DocumentLabelCategory $category)
    {
        Gate::authorize('manage-document-labels');

        $value = $category === DocumentLabelCategory::Service
            ? new Service
            : new DocumentLabelValue(['category' => $category->value]);

        $name = $this->saveName($request, $category, $value);

        if ($request->expectsJson()) {
            return response()->json(['id' => $value->id, 'name' => $name, 'active' => true], 201);
        }

        return redirect()->route('document-labels.index', $category->value)->with('success', 'Valeur ajoutée.');
    }

    public function update(Request $request, DocumentLabelCategory $category, int $id)
    {
        Gate::authorize('manage-document-labels');

        $this->saveName($request, $category, $this->findValue($category, $id));

        return redirect()->route('document-labels.index', $category->value)->with('success', 'Valeur renommée.');
    }

    public function setActive(Request $request, DocumentLabelCategory $category, int $id)
    {
        Gate::authorize('manage-document-labels');

        $validated = $request->validate(['active' => ['required', 'boolean']]);
        $column = $category === DocumentLabelCategory::Service ? 'is_document_label_active' : 'is_active';
        $this->findValue($category, $id)->forceFill([$column => (bool) $validated['active']])->save();

        return redirect()->route('document-labels.index', $category->value)->with('success', 'Disponibilité de la valeur mise à jour.');
    }

    private function findValue(DocumentLabelCategory $category, int $id): Model
    {
        return $category === DocumentLabelCategory::Service
            ? Service::query()->findOrFail($id)
            : DocumentLabelValue::query()->where('category', $category->value)->findOrFail($id);
    }

    private function saveName(Request $request, DocumentLabelCategory $category, Model $value): string
    {
        if (is_string($request->input('name'))) {
            $request->merge(['name' => Str::squish($request->input('name'))]);
        }

        $rules = ['required', 'string', 'max:255'];
        if ($category === DocumentLabelCategory::Year) {
            $rules[] = 'regex:/^[1-9][0-9]{3}$/';
        }

        $name = $request->validate(['name' => $rules], [
            'name.required' => 'Saisissez une valeur.',
            'name.regex' => 'Saisissez une année sur quatre chiffres.',
        ])['name'];

        $normalized = DocumentLabelValue::normalize($name);
        $query = $category === DocumentLabelCategory::Service
            ? Service::query()->whereRaw('LOWER(nom) = ?', [$normalized])
            : DocumentLabelValue::query()->where('category', $category->value)->where('normalized_name', $normalized);

        if ($value->exists) {
            $query->whereKeyNot($value->getKey());
        }

        if ($query->exists()) {
            throw ValidationException::withMessages(['name' => 'Cette valeur existe déjà dans cette catégorie.']);
        }

        try {
            if ($value instanceof Service) {
                $value->nom = $name;
            } else {
                $value->fill(['name' => $name, 'normalized_name' => $normalized]);
            }
            $value->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'Cette valeur existe déjà dans cette catégorie.']);
        }

        return $name;
    }
}
