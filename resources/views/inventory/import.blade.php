@extends('layouts.inventory')
@section('title', 'Importer un classeur')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Importer un classeur Excel" :back-href="route('inventory.index')" back-label="Retour à l’inventaire" />
        <x-ui.feedback />

        @if (session('import-issues'))
            <section class="ui-card border-red-200" role="alert">
                <div class="ui-section-head"><h2 class="text-base">Import interrompu</h2></div>
                <div class="ui-pane text-sm">
                    <p>{{ session('import-issue-count') }} ligne(s) à vérifier dans le classeur. Corrige-les avant de relancer l’import.</p>
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach (session('import-issues') as $issue)<li>{{ $issue }}</li>@endforeach
                    </ul>
                </div>
            </section>
        @endif

        @if ($report = session('import-report'))
            <section class="ui-card overflow-hidden" role="status">
                <div class="ui-section-head flex flex-wrap items-center justify-between gap-3 bg-brand-700 text-white">
                    <h2 class="text-base text-white">Résultat de l’import</h2>
                    <a href="{{ route('inventory.index') }}" class="ui-button ui-button-small border-white/40 text-white hover:bg-white/10">Voir l’inventaire</a>
                </div>
                <dl class="grid grid-cols-2 gap-4 p-4 text-sm sm:grid-cols-4 sm:p-6">
                    @foreach ([
                        'Fiches ajoutées' => $report['saved']['created'],
                        'Lignes déjà traitées' => $report['saved']['skipped'],
                        'Codes secteur rectifiés' => $report['stats']['corrected_sectors'],
                        'Codes matériel rectifiés' => $report['stats']['corrected_types'],
                        'Unités renseignées' => $report['stats']['units'],
                        'Appareils sans type' => $report['stats']['no_type'],
                        'Fiches à vérifier' => $report['stats']['records'] - $report['stats']['units'],
                        'Lignes vides ignorées' => $report['stats']['blank'],
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs text-muted">{{ $label }}</dt>
                            <dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ number_format($value, 0, ',', ' ') }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($report['corrections'])
                    <details class="border-t border-line px-4 py-4 text-sm sm:px-6">
                        <summary class="cursor-pointer font-semibold">Corrections de codes secteur détectées</summary>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            @foreach ($report['corrections'] as $correction)
                                <li class="ui-badge ui-badge-neutral">{{ $correction['source'] }} → {{ $correction['sector'] }} · {{ $correction['count'] }}</li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </section>
        @endif

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
            <section class="ui-card">
                <div class="ui-section-head flex items-center gap-2">
                    <x-ui.icon name="file" class="size-5 text-brand-800" /> <h2 class="text-base">Classeur d’inventaire</h2>
                </div>
                <form action="{{ route('inventory.import.store') }}" method="POST" enctype="multipart/form-data" class="ui-pane"
                    onsubmit="return confirm('Importer les fiches de ce classeur dans l’inventaire ?')">
                    @csrf
                    <div>
                        <label for="workbook" class="ui-label">Fichier Excel</label>
                        <input name="workbook" id="workbook" type="file" accept=".xlsx" required class="ui-input">
                        <p class="mt-2 text-xs text-muted">Format .xlsx · 5 Mo maximum</p>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="ui-button ui-button-primary">
                            <x-ui.icon name="archive" class="size-4" /> Importer les fiches
                        </button>
                    </div>
                </form>
            </section>
            <aside class="ui-card">
                <div class="ui-section-head"><h2 class="text-base">Règles d’import</h2></div>
                <ul class="space-y-3 p-4 text-sm text-muted sm:p-6">
                    <li>Utilise la feuille d’inventaire, avec les colonnes <strong>Secteur</strong> à <strong>Codification</strong> dans l’ordre du modèle.</li>
                    <li>Les codes secteur sont normalisés à partir du référentiel. Une fiche conserve la ligne Excel et les anciens codes.</li>
                    <li>Une quantité de 2 génère deux fiches avec des codes individuels. Les quantités absentes ou à zéro restent à vérifier.</li>
                    <li>Les fiches rejoignent l’inventaire général. Leur périmètre est proposé à partir de la catégorie et du matériel décrit.</li>
                    <li>Les lignes identiques déjà importées sont ignorées. Modifie les fiches existantes dans l’inventaire pour enregistrer les corrections.</li>
                </ul>
            </aside>
        </div>
    </div>
@endsection
