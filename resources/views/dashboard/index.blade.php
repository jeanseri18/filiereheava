@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
    @php
        $isAdmin = auth()->user()->role === 'admin';
        $statistics = [
            ['Dossiers', $totalFolders, 'folder', 'bg-brand-700 text-white'],
            ['Fichiers', $totalFiles, 'file', 'bg-brand-700 text-white'],
            ['Dossiers archivés', $archivedFolders, 'archive', 'bg-sky-50 text-sky-800'],
        ];
        $shortcuts = [
            ['documents.index', 'folder', 'Voir les dossiers'],
            ['documents.files.index', 'file', 'Voir les fichiers'],
        ];
        if ($isAdmin) {
            $shortcuts[] = ['archives.index', 'archive', 'Consulter les archives'];
        }
    @endphp

    <div class="ui-page">
        <x-ui.page-heading title="Tableau de bord">
            <x-slot:actions>
                <a href="{{ route('documents.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un dossier
                </a>
            </x-slot:actions>
        </x-ui.page-heading>

        <dl aria-label="Statistiques de l’archivage" class="grid gap-3 sm:grid-cols-3">
            @foreach ($statistics as [$label, $value, $icon, $tone])
                <div class="ui-card ui-kpi">
                    <div class="flex items-start justify-between gap-2">
                        <dt>{{ $label }}</dt>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg {{ $tone }}"><x-ui.icon :name="$icon" class="size-4" /></span>
                    </div>
                    <dd>{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,2.5fr)_minmax(15rem,1fr)]">
            <section class="ui-card overflow-hidden" aria-labelledby="recent-activity">
                <div class="ui-section-head flex flex-wrap items-center justify-between gap-2">
                    <h2 id="recent-activity" class="text-base">Dernières actions</h2>
                    @if ($isAdmin)
                        <a href="{{ route('histories.index') }}" class="text-sm font-semibold text-brand-800 hover:underline">Voir l’historique</a>
                    @endif
                </div>
                @if ($recentActions->isEmpty())
                    <x-ui.empty-state icon="clock" title="Aucune activité récente." />
                @else
                    <div class="ui-table-scroll">
                        <table class="ui-table">
                            <thead><tr><th scope="col">Action</th><th scope="col">Dossier</th><th scope="col">Utilisateur</th><th scope="col">Date</th></tr></thead>
                            <tbody>
                                @foreach ($recentActions as $action)
                                    <tr>
                                        <td>{{ $action->action }}</td>
                                        <td>{{ $action->document?->nom ?? '—' }}</td>
                                        <td>{{ $action->user?->nom ?? '—' }}</td>
                                        <td>{{ $action->action_date ? \Illuminate\Support\Carbon::parse($action->action_date)->format('d/m/Y H:i') : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="ui-card overflow-hidden" aria-labelledby="document-shortcuts">
                <div class="ui-section-head"><h2 id="document-shortcuts" class="text-base">Accès rapides</h2></div>
                <ul class="divide-y divide-line/70">
                    @foreach ($shortcuts as [$routeName, $icon, $label])
                        <li>
                            <a href="{{ route($routeName) }}" class="group flex items-center gap-2.5 px-4 py-3.5 text-sm font-semibold hover:bg-slate-50">
                                <span class="ui-icon-box size-8 rounded-lg"><x-ui.icon :name="$icon" class="size-4" /></span>
                                <span class="flex-1">{{ $label }}</span>
                                <x-ui.icon name="arrow-right" class="size-4 text-brand-800 transition-transform group-hover:translate-x-0.5" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
@endsection
