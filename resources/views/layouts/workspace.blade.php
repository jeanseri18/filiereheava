@php
    $workspaces = [
        'documents' => ['Gestion des documents', 'dashboard', 'folder', 'Espace documents'],
        'rh' => ['Ressources humaines', 'dashboardrh', 'users', 'Espace RH'],
        'inventory' => ['Inventaire général', 'inventory.index', 'archive', 'Inventaire général'],
    ];
    [$areaTitle, $home, $areaIcon, $areaLabel] = $workspaces[$area];
    $pageTitle = trim($__env->yieldContent('title')) ?: $areaTitle;
    $user = auth()->user();
    if (! $user?->can('manage-inventory')) {
        unset($workspaces['inventory']);
    }
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head', ['title' => $pageTitle])
    @stack('styles')
</head>
<body class="ui-application min-h-dvh"
    x-data="{ sidebarOpen: false, desktop: window.matchMedia('(min-width: 64rem)').matches }"
    x-on:resize.window="desktop = window.matchMedia('(min-width: 64rem)').matches; if (desktop) sidebarOpen = false"
    x-on:keydown.escape.window="if (sidebarOpen) { sidebarOpen = false; $refs.menuButton.focus() }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:z-60 focus:bg-white focus:p-3">Aller au contenu</a>

    <div x-cloak x-show="sidebarOpen" x-on:click="sidebarOpen = false; $refs.menuButton.focus()"
        class="fixed inset-0 z-40 bg-brand-950/55 lg:hidden no-print" aria-hidden="true"></div>
    <aside id="workspace-sidebar" aria-label="{{ $areaTitle }}" x-show="desktop || sidebarOpen" x-cloak
        class="fixed inset-y-0 left-0 z-50 flex w-62 flex-col bg-brand-600 text-white lg:flex!">
        <div class="flex min-h-18 shrink-0 items-center justify-between border-b border-white/25 px-5">
            <a href="{{ route('menu') }}" aria-label="Choisir un espace" class="rounded-md py-2">
                <img src="{{ asset('logobg.png') }}" width="540" height="173" alt="FPH-CI" class="h-auto w-32">
            </a>
            <button type="button" x-ref="closeMenu" class="rounded-lg p-2 text-white hover:bg-brand-700 lg:hidden"
                aria-label="Fermer le menu" x-on:click="sidebarOpen = false; $refs.menuButton.focus()">
                <x-ui.icon name="close" />
            </button>
        </div>

        <div class="mx-3 mt-4 flex shrink-0 items-center gap-2.5 rounded-xl bg-brand-700 px-3 py-2.5 text-sm font-semibold">
            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-white/10 text-white">
                <x-ui.icon :name="$areaIcon" class="size-4" />
            </span>
            <span>{{ $areaLabel }}</span>
        </div>

        @include('layouts.partials.workspace-nav')

        <div class="shrink-0 space-y-1 border-t border-white/25 p-3">
            <x-ui.nav-link route-name="profile.edit" icon="person">Mon profil</x-ui.nav-link>
            <x-ui.nav-link route-name="menu" icon="dashboard">Accueil des espaces</x-ui.nav-link>
        </div>
    </aside>

    <div class="min-w-0 lg:pl-62">
        <header class="sticky top-0 z-30 border-b border-line bg-white">
            <div class="mx-auto flex min-h-16 max-w-360 items-center justify-between gap-3 px-4 sm:px-7 xl:px-9">
                <div class="flex min-w-0 items-center gap-2">
                    <button type="button" x-ref="menuButton" x-on:click="sidebarOpen = true; $nextTick(() => $refs.closeMenu.focus())"
                        :aria-expanded="sidebarOpen.toString()" aria-expanded="false" aria-controls="workspace-sidebar"
                        aria-label="Afficher le menu" class="shrink-0 rounded-lg p-2 text-brand-900 hover:bg-slate-50 lg:hidden">
                        <x-ui.icon name="menu" />
                    </button>
                    <nav aria-label="Fil d’Ariane" class="flex min-w-0 items-center gap-2 text-sm">
                        <a href="{{ route('menu') }}" class="hidden shrink-0 font-medium text-muted hover:text-brand-800 sm:block">Espaces</a>
                        <span class="hidden text-brand-300 sm:block" aria-hidden="true">/</span>
                        <a href="{{ route($home) }}" class="truncate font-semibold text-ink hover:text-brand-800">{{ $areaTitle }}</a>
                    </nav>
                </div>
                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <details class="group relative no-print" x-on:click.outside="$el.open = false"
                        x-on:keydown.escape="if ($el.open) { $el.open = false; $refs.spaceToggle.focus() }">
                        <summary x-ref="spaceToggle" aria-label="Changer d’espace"
                            class="ui-button ui-button-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                            <x-ui.icon name="dashboard" class="size-4" />
                            <span class="sm:hidden">Espaces</span>
                            <span class="hidden sm:inline">Changer d’espace</span>
                            <x-ui.icon name="chevron" class="size-3.5 text-muted group-open:rotate-180" />
                        </summary>
                        <nav aria-label="Changer d’espace" class="absolute right-0 z-10 mt-2 w-60 space-y-1 rounded-xl border border-line bg-white p-1.5 shadow-lg shadow-brand-950/10 sm:w-64">
                            @foreach ($workspaces as $key => [$name, $target, $icon])
                                <a href="{{ route($target) }}" @if ($area === $key) aria-current="true" @endif
                                    @class([
                                        'flex min-h-11 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-semibold',
                                        'bg-brand-800 text-white' => $area === $key,
                                        'text-ink hover:bg-canvas' => $area !== $key,
                                    ])>
                                    <x-ui.icon :name="$icon" class="size-4" />
                                    <span class="flex-1">{{ $name }}</span>
                                    @if ($area === $key)<x-ui.icon name="check" class="size-4" />@endif
                                </a>
                            @endforeach
                        </nav>
                    </details>
                    @if ($user)
                        <details class="relative" x-on:click.outside="$el.open = false" x-on:keydown.escape="$el.open = false">
                            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg p-1 text-sm font-semibold text-ink hover:bg-canvas [&::-webkit-details-marker]:hidden" aria-label="Compte">
                                <x-ui.avatar :name="$user->nom" :src="$user->profilePhotoUrl()" class="size-8" />
                                <span class="hidden max-w-36 truncate md:block">{{ $user->nom }}</span>
                                <x-ui.icon name="chevron" class="hidden size-4 text-muted md:block" />
                            </summary>
                            <div class="absolute right-0 mt-2 w-51 rounded-xl border border-line bg-white p-1.5 shadow-lg shadow-brand-950/8">
                                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-canvas">Mon profil</a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50">Déconnexion</button>
                                </form>
                            </div>
                        </details>
                    @endif
                </div>
            </div>
        </header>

        <main id="main-content" class="ui-workspace mx-auto max-w-360 px-4 py-6 sm:px-7 sm:py-8 xl:px-9">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
