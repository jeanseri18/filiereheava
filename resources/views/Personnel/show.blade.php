@extends('layouts.apprh')
@section('title', 'Dossier du personnel')

@section('content')
<div class="ui-page">
    @php
        $canManage = in_array(auth()->user()->permissionrh, ['rh', 'valideur'], true);
    @endphp
    <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-linear-to-br from-brand-900 to-brand-700 p-5 text-white sm:p-7">
        <div class="flex min-w-0 items-center gap-4">
            <x-ui.avatar :name="$user->nom" :src="$user->profilePhotoUrl()" class="size-16 border-2 border-white/70 text-xl" />
            <div class="min-w-0">
                <a href="{{ route('personnel.index') }}" class="text-sm font-semibold text-white/90 hover:underline">Personnel</a>
                <h1 class="mt-1 wrap-break-word text-2xl font-semibold text-white sm:text-3xl">{{ $user->nom }}</h1>
                <p class="mt-1 wrap-break-word text-sm text-white/90">{{ $user->fonction ?: 'Fonction non renseignée' }} · {{ $user->service?->nom ?? 'Service non renseigné' }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($canManage)
                <a href="{{ route('personnel.edit', $user->id) }}" class="ui-button border-white/50 text-white hover:bg-white/10">
                    <x-ui.icon name="edit" class="size-4" /> Modifier le dossier
                </a>
            @elseif ((int) auth()->id() === (int) $user->id)
                <a href="{{ route('profile.edit') }}" class="ui-button border-white/50 text-white hover:bg-white/10">
                    <x-ui.icon name="person" class="size-4" /> Modifier mon profil
                </a>
            @endif
            <span class="ui-badge {{ $user->status === 'actif' ? 'bg-white text-brand-800' : 'border border-white/40 bg-white/10 text-white' }}">
                {{ $user->status === 'actif' ? 'Actif' : 'Inactif' }}
            </span>
        </div>
    </header>
    <x-ui.feedback />

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Synthèse du dossier RH">
        <div class="ui-card flex items-center gap-4 p-4">
            <span class="ui-icon-box"><x-ui.icon name="file" class="size-5" /></span>
            <dl><dt class="text-sm text-muted">Documents RH</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ $documents->count() }}</dd></dl>
        </div>
        <div class="ui-card flex items-center gap-4 p-4">
            <span class="ui-icon-box"><x-ui.icon name="calendar" class="size-5" /></span>
            <dl><dt class="text-sm text-muted">Demandes d’absence</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ $user->demandesAbsences->count() }}</dd></dl>
        </div>
        <div class="ui-card flex items-center gap-4 p-4">
            <span class="ui-icon-box"><x-ui.icon name="clock" class="size-5" /></span>
            <dl><dt class="text-sm text-muted">Demandes de congés</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ $user->demandesDepartConges->count() }}</dd></dl>
        </div>
        <div class="ui-card flex items-center gap-4 p-4">
            <span class="ui-icon-box"><x-ui.icon name="check" class="size-5" /></span>
            <dl><dt class="text-sm text-muted">Attestations de travail</dt><dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ $user->attestationsTravail->count() }}</dd></dl>
        </div>
    </section>

    <div class="ui-grid items-start">
        <section class="ui-card md:col-span-4" aria-labelledby="employee-details">
            <div class="ui-section-head"><h2 id="employee-details" class="text-base">Profil professionnel</h2></div>
            <dl class="divide-y divide-line/70 px-4 py-1 sm:px-6">
                @foreach ([
                    'Matricule' => $user->matricule,
                    'E-mail' => $user->email,
                    'Fonction' => $user->fonction,
                    'Service' => $user->service?->nom,
                    'N° CNPS' => $user->numcnps,
                    'Rôle' => $user->roleLabel(),
                    'Permission RH' => $user->hrPermissionLabel(),
                ] as $label => $value)
                    <div class="py-2.5">
                        <dt class="text-xs text-muted">{{ $label }}</dt>
                        <dd class="mt-0.5 wrap-break-word text-sm font-semibold">{{ $value ?: '—' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <div class="md:col-span-8 mb-4">
            <div class="ui-card">
                <div class="ui-section-head">
                    <h2 class="text-base">Documents RH</h2>
                </div>
                <div class="ui-pane">
                    @if($documents->count() > 0)
                        <div class="ui-table-scroll">
                            <table class="ui-table">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th>Nom du document</th>
                                        <th>Catégorie</th>
                                        <th>Sous-catégorie</th>
                                        <th>Date d'ajout</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documents as $document)
                                        <tr>
                                            <td>{{ $document->nom_document }}</td>
                                            <td>{{ $document->categorie?->nom ?? 'Non défini' }}</td>
                                            <td>{{ $document->sousCategorie?->nom ?? 'Non défini' }}</td>
                                            <td>{{ $document->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                @if($document->file_url)
                                                    <a href="{{ route('document_rh.show', $document->id) }}" class="ui-button ui-button-small ui-button-secondary" target="_blank" rel="noopener">
                                                        <x-ui.icon name="eye" class="inline size-4" /> Voir
                                                    </a>
                                                    <a href="{{ route('document_rh.show', $document->id) }}" class="ui-button ui-button-small ui-button-secondary" download>
                                                        <x-ui.icon name="download" class="inline size-4" /> Télécharger
                                                    </a>
                                                @else
                                                    <span class="text-slate-600">Aucun fichier</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="ui-alert ui-alert-info">
                            Aucun document n'est disponible pour cet employé.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Onglets pour les différentes demandes -->
    <div class="ui-grid">
        <div class="col-span-full">
            <div class="ui-card">
                <div class="ui-section-head">
                    <h5 class="font-semibold mb-0">Historique des demandes</h5>
                </div>
                <div class="ui-pane" x-data="tabs('absences')">
                    <ul class="ui-tablist" role="tablist" aria-label="Demandes du personnel" x-on:keydown="moveTab($event)">
                        <li role="presentation">
                            <button type="button" class="ui-tab" id="absences-tab" data-tab="absences" role="tab" aria-controls="absences"
                                aria-selected="true" :aria-selected="(selectedTab === 'absences').toString()"
                                :tabindex="selectedTab === 'absences' ? 0 : -1" x-on:click="selectedTab = 'absences'">
                                Demandes d'absence
                            </button>
                        </li>
                        <li role="presentation">
                            <button type="button" class="ui-tab" id="conges-tab" data-tab="conges" role="tab" aria-controls="conges"
                                aria-selected="false" :aria-selected="(selectedTab === 'conges').toString()"
                                :tabindex="selectedTab === 'conges' ? 0 : -1" x-on:click="selectedTab = 'conges'">
                                Demandes de congés
                            </button>
                        </li>
                        <li role="presentation">
                            <button type="button" class="ui-tab" id="attestations-tab" data-tab="attestations" role="tab" aria-controls="attestations"
                                aria-selected="false" :aria-selected="(selectedTab === 'attestations').toString()"
                                :tabindex="selectedTab === 'attestations' ? 0 : -1" x-on:click="selectedTab = 'attestations'">
                                Attestations
                            </button>
                        </li>
                    </ul>

                    <div class="pt-3">
                        <!-- Demandes d'absence -->
                        <div id="absences" role="tabpanel" aria-labelledby="absences-tab" x-show="selectedTab === 'absences'">
                            @if($user->demandesAbsences->count() > 0)
                                <div class="ui-table-scroll">
                                    <table class="ui-table">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th>Date de demande</th>
                                                <th>Objet</th>
                                                <th>Du</th>
                                                <th>Au</th>
                                                <th>Nombre de jours</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($user->demandesAbsences as $demande)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($demande->date_creation)->format('d/m/Y') }}</td>
                                                    <td>{{ $demande->objet_demande }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</td>
                                                    <td>{{ $demande->nombre_jours }}</td>
                                                    <td>
                                                        @if($demande->validation_superieur)
                                                            <span class="ui-badge ui-badge-success">Validée</span>
                                                        @else
                                                            <span class="ui-badge ui-badge-danger">Non validée</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('demandes_absence.show', $demande->id) }}" class="ui-button ui-button-small ui-button-secondary">
                                                            <x-ui.icon name="eye" class="inline size-4" /> Voir
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="ui-alert ui-alert-info">
                                    Aucune demande d'absence pour cet employé.
                                </div>
                            @endif
                        </div>

                        <!-- Demandes de congés -->
                        <div id="conges" role="tabpanel" aria-labelledby="conges-tab" x-show="selectedTab === 'conges'" x-cloak>
                            @if($user->demandesDepartConges->count() > 0)
                                <div class="ui-table-scroll">
                                    <table class="ui-table">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th>Service/Secteur</th>
                                                <th>Motif</th>
                                                <th>Du</th>
                                                <th>Au</th>
                                                <th>Jours ouvrables</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($user->demandesDepartConges as $demande)
                                                <tr>
                                                    <td>{{ $demande->service_secteur }}</td>
                                                    <td>{{ $demande->motif }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</td>
                                                    <td>{{ $demande->nombre_jours_ouvrables }}</td>
                                                    <td>
                                                        @if($demande->avis_superieur)
                                                            <span class="ui-badge ui-badge-success">Validée</span>
                                                        @else
                                                            <span class="ui-badge ui-badge-danger">Non validée</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('demandes.show', $demande->id) }}" class="ui-button ui-button-small ui-button-secondary">
                                                            <x-ui.icon name="eye" class="inline size-4" /> Voir
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="ui-alert ui-alert-info">
                                    Aucune demande de congé pour cet employé.
                                </div>
                            @endif
                        </div>

                        <!-- Attestations -->
                        <div id="attestations" role="tabpanel" aria-labelledby="attestations-tab" x-show="selectedTab === 'attestations'" x-cloak>
                            <div x-data="tabs('travail')">
                            <ul class="ui-tablist mb-3" role="tablist" aria-label="Types d’attestation" x-on:keydown="moveTab($event)">
                                <li role="presentation">
                                    <button type="button" class="ui-tab" id="travail-tab" data-tab="travail" role="tab" aria-controls="travail"
                                aria-selected="true" :aria-selected="(selectedTab === 'travail').toString()"
                                :tabindex="selectedTab === 'travail' ? 0 : -1" x-on:click="selectedTab = 'travail'">
                                        Attestations de travail
                                    </button>
                                </li>
                                <li role="presentation">
                                    <button type="button" class="ui-tab" id="stage-tab" data-tab="stage" role="tab" aria-controls="stage"
                                aria-selected="false" :aria-selected="(selectedTab === 'stage').toString()"
                                :tabindex="selectedTab === 'stage' ? 0 : -1" x-on:click="selectedTab = 'stage'">
                                        Attestations de stage
                                    </button>
                                </li>
                            </ul>

                            <div>
                                <!-- Attestations de travail -->
                                <div id="travail" role="tabpanel" aria-labelledby="travail-tab" x-show="selectedTab === 'travail'">
                                    @if($user->attestationsTravail->count() > 0)
                                        <div class="ui-table-scroll">
                                            <table class="ui-table">
                                                <thead class="bg-slate-50">
                                                    <tr>
                                                        <th>Date de création</th>
                                                        <th>Type de contrat</th>
                                                        <th>Lieu de travail</th>
                                                        <th>Date d'embauche</th>
                                                        <th>Statut</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($user->attestationsTravail as $attestation)
                                                        <tr>
                                                            <td>{{ $attestation->created_at->format('d/m/Y') }}</td>
                                                            <td>{{ $attestation->type_contrat }}</td>
                                                            <td>{{ $attestation->lieu_travail }}</td>
                                                            <td>{{ $attestation->date_embauche->format('d/m/Y') }}</td>
                                                            <td>
                                                                @if($attestation->validation_directeur)
                                                                    <span class="ui-badge ui-badge-success">Validée</span>
                                                                @else
                                                                    <span class="ui-badge ui-badge-danger">Non validée</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('attestations_travail.show', $attestation->id) }}" class="ui-button ui-button-small ui-button-secondary">
                                                                    <x-ui.icon name="eye" class="inline size-4" /> Voir
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="ui-alert ui-alert-info">
                                            Aucune attestation de travail pour cet employé.
                                        </div>
                                    @endif
                                </div>

                                <!-- Attestations de stage -->
                                <div id="stage" role="tabpanel" aria-labelledby="stage-tab" x-show="selectedTab === 'stage'" x-cloak>
                                    @if($user->AttestationStages->count() > 0)
                                        <div class="ui-table-scroll">
                                            <table class="ui-table">
                                                <thead class="bg-slate-50">
                                                    <tr>
                                                        <th>Date de création</th>
                                                        <th>Secteur</th>
                                                        <th>Durée</th>
                                                        <th>Date début</th>
                                                        <th>Date fin</th>
                                                        <th>Statut</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($user->AttestationStages as $attestation)
                                                        <tr>
                                                            <td>{{ $attestation->created_at->format('d/m/Y') }}</td>
                                                            <td>{{ $attestation->secteur }}</td>
                                                            <td>{{ $attestation->duree_stage }} mois</td>
                                                            <td>{{ \Carbon\Carbon::parse($attestation->date_debut)->format('d/m/Y') }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($attestation->date_fin)->format('d/m/Y') }}</td>
                                                            <td>
                                                                @if($attestation->validation_directeur)
                                                                    <span class="ui-badge ui-badge-success">Validée</span>
                                                                @else
                                                                    <span class="ui-badge ui-badge-danger">Non validée</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('attestations_stage.show', $attestation->id) }}" class="ui-button ui-button-small ui-button-secondary">
                                                                    <x-ui.icon name="eye" class="inline size-4" /> Voir
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="ui-alert ui-alert-info">
                                            Aucune attestation de stage pour cet employé.
                                        </div>
                            </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
