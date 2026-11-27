<?php

namespace App\Console\Commands;

use App\Services\InventoryImport;
use Illuminate\Console\Command;
use InvalidArgumentException;

class ImportInventory extends Command
{
    protected $signature = 'inventaire:importer {classeur : Chemin du fichier XLSX} {--apercu : Analyser sans enregistrer}';

    protected $description = 'Importer les fiches de matériel et appliquer les codes secteur du référentiel';

    public function handle(InventoryImport $import): int
    {
        $path = $this->argument('classeur');
        if (! is_file($path) || ! is_readable($path)) {
            $this->error('Classeur introuvable ou illisible.');

            return self::FAILURE;
        }

        try {
            $read = $import->read($path, basename($path));
        } catch (InvalidArgumentException $error) {
            $this->error($error->getMessage());

            return self::FAILURE;
        }

        if ($read['issues']) {
            foreach (array_slice($read['issues'], 0, 20) as $issue) {
                $this->error($issue);
            }
            $this->error(count($read['issues']).' ligne(s) à corriger.');

            return self::FAILURE;
        }

        $stats = $read['stats'];
        $this->table(['Lignes source', 'Appareils', 'Codes secteur corrigés', 'Codes matériel corrigés', 'Appareils sans type', 'Sans quantité', 'Lignes vides'], [[
            $stats['rows'], $stats['units'], $stats['corrected_sectors'], $stats['corrected_types'],
            $stats['no_type'], $stats['no_quantity'], $stats['blank'],
        ]]);

        if (! $this->option('apercu')) {
            $saved = $import->save($read['rows']);
            $this->info($saved['created'].' fiche(s) ajoutée(s), '.$saved['skipped'].' ligne(s) déjà traitée(s).');
        }

        return self::SUCCESS;
    }
}
