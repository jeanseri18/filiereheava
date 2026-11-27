<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentFile;
use App\Models\DocumentLabelValue;
use App\Models\Service;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ArchiveDemoSeeder extends Seeder
{
    public function run(): void
    {
        $email = getenv('ARCHIVAGE_DEMO_EMAIL');
        if (! $email) {
            throw new RuntimeException('Indique le compte de démonstration dans ARCHIVAGE_DEMO_EMAIL.');
        }

        $owner = User::query()->where('email', $email)->firstOrFail();
        $years = DocumentLabelValue::query()->where('category', 'year')->where('name', '2026')->firstOrFail();
        $types = DocumentLabelValue::query()->where('category', 'type')->where('is_active', true)->orderBy('id')->pluck('id');
        $projects = DocumentLabelValue::query()->where('category', 'project')->where('is_active', true)->orderBy('id')->pluck('id');
        $services = Service::query()->where('is_document_label_active', true)->orderBy('id')->limit(3)->pluck('id');

        if ($types->isEmpty() || $services->isEmpty()) {
            throw new RuntimeException('Un type et un service actifs sont nécessaires pour la démonstration.');
        }

        $subjects = ['Suivi de terrain', 'Correspondance', 'Préparation des ateliers', 'Réunion interne', 'Relevé de mission'];
        $disk = Storage::disk('local');
        $newPaths = [];

        try {
            DB::transaction(function () use ($owner, $years, $types, $projects, $services, $subjects, $disk, &$newPaths) {
                User::query()->lockForUpdate()->findOrFail($owner->id);

                for ($index = 0; $index < 20; $index++) {
                    $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                    $subject = $subjects[$index % count($subjects)];
                    $labels = [
                        'label_year_id' => $years->id,
                        'label_type_id' => $types[$index % $types->count()],
                        'label_project_id' => $projects->get($index % max(1, $projects->count())),
                        'label_service_id' => $services[$index % $services->count()],
                    ];

                    $folder = Document::query()->firstOrCreate([
                        'id_creator' => $owner->id,
                        'nom' => "Démo · Dossier {$number} — {$subject}",
                    ], $labels + ['type_doc' => 'document', 'type_share' => 'privé']);

                    $path = "document-files/demo-{$owner->id}/piece-{$number}.pdf";
                    if (! $disk->exists($path)) {
                        $pdf = Pdf::loadHTML(
                            '<meta charset="utf-8"><h1>Pièce de démonstration '.$number.'</h1><p>'.e($subject).
                            '</p><p>Fichier fictif pour tester la recherche, l’aperçu et la pagination.</p>'
                        )->output();
                        if (! $disk->put($path, $pdf, ['visibility' => 'private'])) {
                            throw new RuntimeException('Impossible d’enregistrer le PDF de démonstration.');
                        }
                        $newPaths[] = $path;
                    }

                    DocumentFile::query()->firstOrCreate(['path' => $path], $labels + [
                        'id_creator' => $owner->id,
                        'document_id' => $index < 10 ? $folder->id : null,
                        'name' => "Démo · Pièce {$number} — {$subject}.pdf",
                        'mime_type' => 'application/pdf',
                        'size' => $disk->size($path),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            $disk->delete($newPaths);

            throw $exception;
        }
    }
}
