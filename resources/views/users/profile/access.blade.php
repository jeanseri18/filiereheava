<section class="ui-card" aria-labelledby="account-access">
    <div class="ui-section-head flex items-center gap-2.5">
        <x-ui.icon name="settings" class="size-5 text-brand-800" />
        <h2 id="account-access" class="text-base">Droits d’accès</h2>
    </div>
    <dl class="divide-y divide-line px-4 sm:px-6">
        @foreach ([
            'Rôle' => $employee->roleLabel(),
            'Permission RH' => $employee->hrPermissionLabel(),
            'Validateur' => $employee->is_validator ? 'Oui' : 'Non',
        ] as $label => $value)
            <div class="flex flex-wrap justify-between gap-x-3 gap-y-1 py-3">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="wrap-break-word text-sm font-semibold">{{ filled($value) ? $value : 'Non renseigné' }}</dd>
            </div>
        @endforeach
    </dl>
</section>
