@php
    $user = auth()->user();
    $role = $user?->role;
    $permission = $user?->permissionrh;
@endphp

<nav aria-label="Navigation de l’espace" class="min-h-0 flex-1 space-y-4 overflow-y-auto px-3 py-4">
    @if ($area === 'inventory')
        <div>
            <x-ui.nav-link route-name="inventory.index" icon="archive">Matériel</x-ui.nav-link>
            <x-ui.nav-link route-name="inventory.create" icon="plus">Ajouter du matériel</x-ui.nav-link>
            <x-ui.nav-link route-name="inventory.types.index" match="inventory.types.*" icon="tag">Types de matériel</x-ui.nav-link>
            <x-ui.nav-link route-name="inventory.import.create" match="inventory.import.*" icon="file">Importer un classeur</x-ui.nav-link>
        </div>
    @elseif ($area === 'rh')
        <x-ui.nav-link route-name="dashboardrh" icon="dashboard">Tableau de bord</x-ui.nav-link>
        @if (in_array($permission, ['rh', 'valideur', 'demandeur', 'superieur'], true))
            <div>
                <p class="mb-1.5 px-2.5 text-xs font-semibold text-white">Demandes</p>
                <x-ui.nav-link route-name="demandes.index" match="demandes.*" icon="calendar">Congés</x-ui.nav-link>
                <x-ui.nav-link route-name="demandes_absence.index" match="demandes_absence.*" icon="calendar">Absences</x-ui.nav-link>
                <x-ui.nav-link route-name="demandes_speciales.index" match="demandes_speciales.*" icon="file">Demandes spéciales</x-ui.nav-link>
                <x-ui.nav-link route-name="ordres.index" match="ordres.*" icon="file">Ordres de mission</x-ui.nav-link>
            </div>
            <div>
                <p class="mb-1.5 px-2.5 text-xs font-semibold text-white">Attestations et certificats</p>
                <x-ui.nav-link route-name="attestations_conge.index" match="attestations_conge.*" icon="file">Attestations de congé</x-ui.nav-link>
                <x-ui.nav-link route-name="attestations_stage.index" match="attestations_stage.*" icon="file">Attestations de stage</x-ui.nav-link>
                <x-ui.nav-link route-name="attestations_travail.index" match="attestations_travail.*" icon="file">Attestations de travail</x-ui.nav-link>
                @if (in_array($permission, ['rh', 'valideur'], true))
                    <x-ui.nav-link route-name="attestations.index" match="attestations.*" icon="file">Attestations de reprise</x-ui.nav-link>
                @endif
                <x-ui.nav-link route-name="certificats.index" match="certificats.*" icon="file">Certificats de travail</x-ui.nav-link>
                <x-ui.nav-link route-name="autorisations.index" match="autorisations.*" icon="file">Autorisations d’absence</x-ui.nav-link>
            </div>
            <div>
                <p class="mb-1.5 px-2.5 text-xs font-semibold text-white">Dossiers</p>
                <x-ui.nav-link route-name="document_rh.index" match="document_rh.*" icon="folder">Documents du personnel</x-ui.nav-link>
                @if (in_array($permission, ['rh', 'valideur'], true))
                    <x-ui.nav-link route-name="personnel.index" match="personnel.*" icon="users">Personnel</x-ui.nav-link>
                    <x-ui.nav-link route-name="categories.index" match="categories.*" icon="settings">Catégories</x-ui.nav-link>
                    <x-ui.nav-link route-name="sous-categories.index" match="sous-categories.*" icon="settings">Sous-catégories</x-ui.nav-link>
                @endif
            </div>
        @endif
    @else
        <div>
            <x-ui.nav-link route-name="dashboard" icon="dashboard">Tableau de bord</x-ui.nav-link>
            <x-ui.nav-link route-name="documents.index" match="documents.*" icon="folder">Dossiers et fichiers</x-ui.nav-link>
            <x-ui.nav-link route-name="share_groups.index" match="share_groups.*" icon="share">Groupes de partage</x-ui.nav-link>
            @can('manage-inventory')
                <x-ui.nav-link route-name="inventory.index" icon="archive">Inventaire général</x-ui.nav-link>
            @endcan
            @if ($role === 'secretariat')
                <x-ui.nav-link route-name="courriers.index" match="courriers.*" icon="mail">Courriers</x-ui.nav-link>
            @endif
            @if ($role === 'admin')
                <x-ui.nav-link route-name="archives.index" match="archives.*" icon="archive">Archives</x-ui.nav-link>
                <x-ui.nav-link route-name="histories.index" match="histories.*" icon="clock">Historique</x-ui.nav-link>
            @endif
        </div>
        @if ($role === 'admin')
            <div>
                <p class="mb-1.5 px-2.5 text-xs font-semibold text-white">Administration</p>
                <x-ui.nav-link route-name="services.index" match="services.*" icon="building">Services ou départements</x-ui.nav-link>
                <x-ui.nav-link route-name="users.index" match="users.*" icon="users">Utilisateurs</x-ui.nav-link>
                <x-ui.nav-link route-name="document-labels.index" match="document-labels.*" icon="tag">Étiquettes</x-ui.nav-link>
            </div>
        @endif
    @endif
</nav>
