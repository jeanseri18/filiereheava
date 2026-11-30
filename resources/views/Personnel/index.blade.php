@extends('layouts.apprh')
@section('title', 'Personnel')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Personnel" description="Annuaire des membres du personnel et accès à leurs dossiers RH." />
        <x-ui.feedback />

        <section class="grid gap-3 sm:grid-cols-3" aria-label="Effectifs">
            <div class="ui-card flex items-center gap-4 p-4 sm:p-5">
                <span class="ui-icon-box"><x-ui.icon name="users" class="size-5" /></span>
                <dl><dt class="text-sm text-muted">Membres du personnel</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ number_format($total, 0, ',', ' ') }}</dd></dl>
            </div>
            <div class="ui-card flex items-center gap-4 p-4 sm:p-5">
                <span class="ui-icon-box"><x-ui.icon name="check" class="size-5" /></span>
                <dl><dt class="text-sm text-muted">Membres actifs</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ number_format($active, 0, ',', ' ') }}</dd></dl>
            </div>
            <div class="ui-card flex items-center gap-4 p-4 sm:p-5">
                <span class="ui-icon-box"><x-ui.icon name="building" class="size-5" /></span>
                <dl><dt class="text-sm text-muted">Services représentés</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ number_format($serviceCount, 0, ',', ' ') }}</dd></dl>
            </div>
        </section>

        <form action="{{ route('personnel.index') }}" method="GET" role="search" aria-label="Rechercher dans le personnel"
            class="ui-card grid gap-3 p-4 sm:grid-cols-[minmax(0,2fr)_minmax(12rem,1fr)_minmax(9rem,0.7fr)_auto_auto] sm:items-end sm:p-5">
            <div class="min-w-0">
                <label for="personnel-q" class="ui-label">Rechercher un membre</label>
                <input id="personnel-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100"
                    class="ui-input" placeholder="Nom, matricule, fonction ou e-mail">
            </div>
            <div>
                <label for="personnel-service" class="ui-label">Service</label>
                <select id="personnel-service" name="service" class="ui-input">
                    <option value="">Tous les services</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected((string) ($filters['service'] ?? '') === (string) $service->id)>{{ $service->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="personnel-status" class="ui-label">Statut</label>
                <select id="personnel-status" name="status" class="ui-input">
                    <option value="">Tous</option>
                    <option value="actif" @selected(($filters['status'] ?? '') === 'actif')>Actif</option>
                    <option value="inactif" @selected(($filters['status'] ?? '') === 'inactif')>Inactif</option>
                </select>
            </div>
            <button type="submit" class="ui-button ui-button-primary">Filtrer</button>
            @if (array_filter($filters, fn ($value) => filled($value)))
                <a href="{{ route('personnel.index') }}" class="ui-button ui-button-secondary">Réinitialiser</a>
            @endif
        </form>

        <section class="ui-card overflow-hidden" aria-labelledby="personnel-list">
            <div class="ui-section-head flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 id="personnel-list" class="text-lg">Annuaire du personnel</h2>
                    <p class="mt-0.5 text-sm font-normal text-muted">{{ $users->total() }} membre{{ $users->total() === 1 ? '' : 's' }}</p>
                </div>
            </div>

            @if ($users->isNotEmpty())
                <div class="ui-table-scroll">
                    <table class="ui-table min-w-220">
                        <thead>
                            <tr>
                                <th scope="col">Membre du personnel</th>
                                <th scope="col">Matricule</th>
                                <th scope="col">Fonction</th>
                                <th scope="col">Service</th>
                                <th scope="col">Rôle</th>
                                <th scope="col">Statut</th>
                                <th scope="col"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>
                                        <a href="{{ route('personnel.show', $user->id) }}" class="flex min-w-52 items-center gap-3 rounded-lg text-ink hover:text-brand-800">
                                            <x-ui.avatar :name="$user->nom" :src="$user->profilePhotoUrl()" />
                                            <span class="min-w-0">
                                                <span class="block wrap-break-word font-semibold">{{ $user->nom }}</span>
                                                <span class="mt-0.5 block wrap-break-word text-xs text-muted">{{ $user->email }}</span>
                                            </span>
                                        </a>
                                    </td>
                                    <td class="tabular-nums">{{ $user->matricule ?: '—' }}</td>
                                    <td>{{ $user->fonction ?: '—' }}</td>
                                    <td>{{ $user->service?->nom ?? '—' }}</td>
                                    <td>{{ $user->roleLabel() ?? '—' }}</td>
                                    <td><span class="ui-badge {{ $user->status === 'actif' ? 'ui-badge-success' : 'ui-badge-neutral' }}">{{ $user->status === 'actif' ? 'Actif' : 'Inactif' }}</span></td>
                                    <td>
                                        <a href="{{ route('personnel.show', $user->id) }}" class="ui-button ui-button-secondary ui-button-small">
                                            Voir le dossier <x-ui.icon name="arrow-right" class="size-4" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-ui.empty-state icon="users" title="Aucun membre trouvé" description="Modifie les critères de recherche ou de filtrage." />
            @endif
        </section>

        {{ $users->onEachSide(1)->links('documents.pagination', ['entryName' => 'membres du personnel']) }}
    </div>
@endsection
