<?php

namespace App\Http\Controllers;

use App\Services\InventoryImport;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class InventoryImportController extends Controller
{
    public function create()
    {
        return view('inventory.import');
    }

    public function store(Request $request, InventoryImport $import)
    {
        $request->validate(['workbook' => ['required', 'file', 'extensions:xlsx', 'max:5120']], [
            'workbook.required' => 'Sélectionne un classeur Excel.',
            'workbook.extensions' => 'Sélectionne un fichier au format .xlsx.',
            'workbook.max' => 'Le classeur doit peser au maximum 5 Mo.',
        ]);

        $file = $request->file('workbook');
        try {
            $read = $import->read($file->getPathname(), $file->getClientOriginalName());
        } catch (InvalidArgumentException $error) {
            throw ValidationException::withMessages(['workbook' => $error->getMessage()]);
        }

        if ($read['issues']) {
            return back()->with('import-issues', array_slice($read['issues'], 0, 20))
                ->with('import-issue-count', count($read['issues']));
        }

        $saved = $import->save($read['rows']);
        $corrections = collect($read['corrections'])->flatMap(fn (array $sources, string $sector) => collect($sources)
            ->map(fn (int $count, string|int $source) => ['source' => $source, 'sector' => $sector, 'count' => $count])
            ->values())->sortByDesc('count')->take(20)->values()->all();

        return back()->with('import-report', [
            'stats' => $read['stats'], 'corrections' => $corrections, 'saved' => $saved,
        ]);
    }
}
