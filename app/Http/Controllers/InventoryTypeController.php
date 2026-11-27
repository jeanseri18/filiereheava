<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Support\InventoryReference;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryTypeController extends Controller
{
    public function index()
    {
        $types = DB::table('inventory_types')->orderBy('name')->get();
        $counts = InventoryItem::query()->whereNotNull('type_code')->groupBy('type_code')
            ->selectRaw('type_code, COUNT(*) AS total')->pluck('total', 'type_code');

        return view('inventory.types', compact('types', 'counts') + ['official' => InventoryReference::TYPES]);
    }

    public function store(Request $request)
    {
        $code = $request->input('code');
        if (is_string($code)) {
            $request->merge(['code' => strtoupper($code)]);
        }
        $entry = $request->validate([
            'code' => ['required', 'string', 'regex:/^[A-Z][A-Z0-9]{1,9}$/', Rule::unique('inventory_types', 'code')],
            'name' => ['required', 'string', 'max:100'],
        ], ['code.regex' => 'Utilise 2 à 10 lettres ou chiffres, en commençant par une lettre.']);

        try {
            DB::table('inventory_types')->insert($entry);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['code' => 'Ce code est déjà utilisé.']);
        }

        return back()->with('success', 'Type de matériel ajouté.');
    }

    public function update(Request $request, string $type)
    {
        $entry = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $query = DB::table('inventory_types')->where('code', $type);
        abort_unless($query->exists(), 404);
        $query->update($entry);

        return back()->with('success', 'Intitulé du type modifié.');
    }

    public function destroy(string $type)
    {
        abort_if(isset(InventoryReference::TYPES[$type]), 403);

        return DB::transaction(function () use ($type) {
            $query = DB::table('inventory_types')->where('code', $type);
            abort_unless($query->lockForUpdate()->first(), 404);
            if (InventoryItem::withTrashed()->where('type_code', $type)->exists()) {
                return back()->with('error', 'Ce code est utilisé par des fiches de l’inventaire.');
            }

            $query->delete();

            return back()->with('success', 'Type retiré.');
        }, 3);
    }
}
