@extends('layouts.inventory')
@section('title', $item->designation)

@section('content')
    <div class="ui-page">
        <x-ui.archive-entry-heading :title="$item->designation" :kind="'Fiche matériel n° '.$item->id"
            icon="archive" :back-href="route('inventory.index')" back-label="Retour à l’inventaire">
            <x-slot:meta>
                <span>{{ $sectors[$item->sector_code] }}</span>
                <span class="rounded-md border border-white/40 px-2 py-0.5 text-xs font-semibold">{{ $item->code() ?? 'Quantité à vérifier' }}</span>
                @if ($item->condition)<span>{{ $item->condition }}</span>@endif
            </x-slot:meta>
            <x-slot:actions>
                <a href="{{ route('inventory.edit', $item) }}" class="ui-button bg-white text-brand-950 hover:bg-slate-50">
                    <x-ui.icon name="edit" class="size-4" /> Modifier
                </a>
                <form action="{{ route('inventory.destroy', $item) }}" method="POST" onsubmit="return confirm('Retirer cette fiche de l’inventaire ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ui-button ui-button-danger"><x-ui.icon name="trash" class="size-4" /> Supprimer</button>
                </form>
            </x-slot:actions>
        </x-ui.archive-entry-heading>
        <x-ui.feedback />

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <section class="ui-card">
                <div class="ui-section-head"><h2 class="text-base">Caractéristiques</h2></div>
                <dl class="grid gap-x-6 gap-y-4 p-4 text-sm sm:grid-cols-2 sm:p-6">
                    @foreach ([
                        'Catégorie' => $item->category,
                        'Sous-catégorie' => $item->subcategory,
                        'Quantité' => $item->quantity,
                        'État' => $item->condition,
                        'Responsable' => $item->custodian,
                        'Marque / modèle' => $item->brand_model,
                        'N° de série' => $item->serial_number,
                        'Immatriculation' => $item->registration,
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs text-muted">{{ $label }}</dt>
                            <dd class="mt-1 font-semibold wrap-anywhere whitespace-pre-line">{{ $value ?? 'Non renseigné' }}</dd>
                        </div>
                    @endforeach
                    <div class="border-t border-line pt-4 sm:col-span-2">
                        <dt class="text-xs text-muted">Observations</dt>
                        <dd class="mt-1 whitespace-pre-wrap wrap-anywhere">{{ $item->notes ?? '—' }}</dd>
                    </div>
                </dl>
            </section>
            <aside class="space-y-5">
                <section class="ui-card">
                    <div class="ui-section-head"><h2 class="text-base">Code individuel</h2></div>
                    <dl class="space-y-3 p-4 text-sm sm:p-6">
                        @if ($item->code())
                            <div>
                                <dt class="sr-only">Identifiant du matériel</dt>
                                <dd class="font-mono text-lg font-semibold">{{ $item->code() }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs text-muted">Code secteur</dt>
                            <dd class="mt-1 font-semibold">{{ $item->sector_code }} · {{ $sectors[$item->sector_code] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Code matériel</dt>
                            <dd class="mt-1 font-semibold">{{ $item->type_code ? $item->type_code.' · '.$types[$item->type_code] : 'À compléter' }}</dd>
                        </div>
                        <div class="border-t border-line pt-3">
                            <dt class="text-xs text-muted">Périmètre d’inventaire</dt>
                            <dd class="mt-1">@include('inventory.scope-badge', ['scope' => $item->scope])</dd>
                        </div>
                    </dl>
                </section>
                @if ($item->source_row)
                    <section class="ui-card">
                        <div class="ui-section-head"><h2 class="text-base">Origine de la fiche</h2></div>
                        <dl class="space-y-3 p-4 text-sm sm:p-6">
                            <div>
                                <dt class="text-xs text-muted">Classeur Excel</dt>
                                <dd class="mt-1 font-semibold wrap-anywhere">{{ $item->source_name }} · ligne {{ $item->source_row }}</dd>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><dt class="text-xs text-muted">Code secteur d’origine</dt><dd>{{ $item->source_sector_code ?? '—' }}</dd></div>
                                <div><dt class="text-xs text-muted">Code matériel d’origine</dt><dd>{{ $item->source_type_code ?? '—' }}</dd></div>
                            </div>
                            <div><dt class="text-xs text-muted">Codification d’origine</dt><dd class="font-mono">{{ $item->source_code ?? '—' }}</dd></div>
                        </dl>
                    </section>
                @endif
                @if ($item->lot_quantity)
                    <section class="ui-card">
                        <div class="ui-section-head"><h2 class="text-base">Lot d’origine</h2></div>
                        <dl class="space-y-3 p-4 text-sm sm:p-6">
                            <div><dt class="text-xs text-muted">Quantité du lot</dt><dd class="font-semibold">{{ $item->lot_quantity }}</dd></div>
                            @if ($item->lot_serial_number)
                                <div><dt class="text-xs text-muted">N° de série du lot</dt><dd class="whitespace-pre-line wrap-anywhere">{{ $item->lot_serial_number }}</dd></div>
                            @endif
                            @if ($item->lot_registration)
                                <div><dt class="text-xs text-muted">Immatriculation du lot</dt><dd class="whitespace-pre-line wrap-anywhere">{{ $item->lot_registration }}</dd></div>
                            @endif
                        </dl>
                    </section>
                @endif
            </aside>
        </div>
    </div>
@endsection
