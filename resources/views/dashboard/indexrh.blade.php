@extends('layouts.apprh')
@section('title', 'Tableau de bord RH')

@section('content')
    @php
        $metrics = [
            ['Demandes de congé', 'demandes_depart_conges', 'demandes.index', 'calendar'],
            ['Demandes d’absence', 'demandes_absence', 'demandes_absence.index', 'calendar'],
            ['Autorisations d’absence', 'autorisations_absence', 'autorisations.index', 'file'],
            ['Attestations de travail', 'attestations_travail', 'attestations_travail.index', 'file'],
            ['Attestations de stage', 'attestations_stage', 'attestations_stage.index', 'file'],
            ['Certificats de travail', 'certificats_travail', 'certificats.index', 'file'],
        ];
    @endphp
    <div class="ui-page">
        <x-ui.page-heading title="Tableau de bord RH" description="Retrouvez vos demandes et suivez leur traitement.">
            @if (auth()->user()?->permissionrh === 'rh')
                <x-slot:actions>
                    <a href="{{ route('personnel.index') }}" class="ui-button ui-button-primary"><x-ui.icon name="users" class="size-4" /> Voir le personnel</a>
                </x-slot:actions>
            @else
                <x-slot:actions>
                    <a href="{{ route('demandes.create') }}" class="ui-button ui-button-primary"><x-ui.icon name="plus" class="size-4" /> Nouvelle demande de congé</a>
                </x-slot:actions>
            @endif
        </x-ui.page-heading>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($metrics as [$label, $key, $routeName, $icon])
                <a href="{{ route($routeName) }}" class="ui-card group flex items-center gap-3 p-4 transition hover:border-brand-300 hover:bg-slate-50 sm:p-5">
                    <span class="ui-icon-box size-11"><x-ui.icon :name="$icon" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm leading-snug font-medium text-muted">{{ $label }}</p>
                        <p class="mt-1 text-2xl leading-none font-semibold tracking-tight text-ink tabular-nums">{{ $stats[$key] }}</p>
                    </div>
                    <x-ui.icon name="arrow-right" class="size-4 text-brand-800 transition-transform group-hover:translate-x-0.5" />
                </a>
            @endforeach
        </div>

        <section class="ui-card overflow-hidden" aria-labelledby="rh-results">
            <div class="ui-section-head"><h2 id="rh-results" class="text-base">Suivi des validations</h2></div>
            <div class="ui-table-scroll">
                <table class="ui-table">
                    <thead><tr><th scope="col">Dossier</th><th scope="col">Validés</th><th scope="col">Rejetés</th><th scope="col">Taux de validation</th></tr></thead>
                    <tbody>
                        @foreach ($metrics as [$label, $key])
                            @continue(! isset($stats[$key . '_validees'], $stats[$key . '_rejetees']))
                            @php
                                $validated = $stats[$key . '_validees'];
                                $rejected = $stats[$key . '_rejetees'];
                                $total = max($stats[$key], $validated + $rejected);
                                $ratio = $total ? (int) round(100 * $validated / $total) : null;
                            @endphp
                            <tr>
                                <td class="font-medium">{{ $label }}</td>
                                <td><span class="ui-badge ui-badge-success tabular-nums">{{ $validated }}</span></td>
                                <td><span class="ui-badge ui-badge-danger tabular-nums">{{ $rejected }}</span></td>
                                <td>
                                    @if ($ratio !== null)
                                        <div class="flex min-w-24 items-center gap-2">
                                            <span class="h-1.5 w-16 rounded bg-brand-100" aria-hidden="true"><span class="block h-1.5 rounded bg-brand-600" style="width: {{ $ratio }}%"></span></span>
                                            <span class="text-sm font-medium text-muted tabular-nums">{{ $ratio }} %</span>
                                        </div>
                                    @else
                                        <span class="text-sm text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
