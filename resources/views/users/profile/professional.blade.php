<section class="ui-card" aria-labelledby="employee-info">
    <div class="ui-section-head flex items-center gap-2.5">
        <x-ui.icon name="building" class="size-5 text-brand-800" />
        <h2 id="employee-info" class="text-base">Informations professionnelles</h2>
    </div>
    <dl class="grid gap-x-6 gap-y-5 p-4 sm:grid-cols-2 sm:p-6">
        @foreach ([
            'Fonction' => $employee->fonction,
            'Service ou département' => $employee->service?->nom,
            'Matricule' => $employee->matricule,
            'N° CNPS / N° de paie' => $employee->numcnps,
        ] as $label => $value)
            <div class="min-w-0">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="mt-1 wrap-break-word text-sm font-semibold">{{ filled($value) ? $value : 'Non renseigné' }}</dd>
            </div>
        @endforeach
    </dl>
</section>
