<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head', ['title' => 'Choisir un espace'])
</head>
<body class="ui-application min-h-dvh">
    <header class="border-b border-line bg-white">
        <div class="mx-auto flex min-h-18 max-w-6xl items-center justify-between gap-4 px-5 sm:px-8">
            <div class="flex min-w-0 items-center gap-4">
                <img src="{{ asset('image.png') }}" alt="FPH-CI" width="869" height="314" class="h-auto w-28 sm:w-32">
                <span class="hidden border-l border-line pl-4 text-sm font-semibold text-ink md:block">Archivage numérique</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="ui-button ui-button-secondary">
                    <x-ui.icon name="logout" class="size-4" /> Déconnexion
                </button>
            </form>
        </div>
    </header>

    @php
        $spaces = [
            [
                'route' => 'dashboard',
                'title' => 'Gestion des documents',
                'description' => 'Consulter, partager et archiver les documents.',
                'action' => 'Accéder aux documents',
                'icon' => 'folder',
                'colors' => '[--space-accent:var(--color-brand-800)] [--space-tint:var(--color-brand-50)] [--space-line:var(--color-brand-200)]',
            ],
            [
                'route' => 'dashboardrh',
                'title' => 'Ressources humaines',
                'description' => 'Retrouver les demandes, les attestations et les dossiers du personnel.',
                'action' => 'Accéder aux services RH',
                'icon' => 'users',
                'colors' => '[--space-accent:#4c4882] [--space-tint:#f2f0fb] [--space-line:#d9d4ec]',
            ],
        ];

        if (auth()->user()->can('manage-inventory')) {
            $spaces[] = [
                'route' => 'inventory.index',
                'title' => 'Inventaire général',
                'description' => 'Recenser le matériel informatique, le mobilier et les équipements des secteurs.',
                'action' => 'Accéder à l’inventaire',
                'icon' => 'archive',
                'colors' => '[--space-accent:#165d63] [--space-tint:#edf7f7] [--space-line:#c9e3e4]',
            ];
        }
    @endphp

    <main class="mx-auto max-w-6xl space-y-5 px-5 py-7 sm:space-y-6 sm:px-8 sm:py-10">
        <section class="relative isolate overflow-hidden rounded-3xl bg-linear-to-r from-brand-950 via-brand-800 to-brand-700 px-6 py-8 text-white sm:px-9 sm:py-10" aria-labelledby="space-title">
            <div class="pointer-events-none absolute -top-32 -right-16 -z-10 size-102 rotate-[-24deg] rounded-[45%] border border-white/25 bg-white/5" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-40 -right-4 -z-10 size-102 rotate-[-24deg] rounded-[45%] border border-white/20" aria-hidden="true"></div>
            <p class="text-sm font-medium leading-relaxed">Bonjour, {{ auth()->user()->nom }}.</p>
            <h1 id="space-title" class="mt-2 text-3xl font-semibold leading-tight tracking-tight sm:text-5xl">Choisir un espace</h1>
        </section>

        <nav aria-label="Espaces de travail" class="grid gap-4 md:grid-cols-2 md:gap-6">
            @foreach ($spaces as $space)
                <a href="{{ route($space['route']) }}" class="ui-card group flex flex-col overflow-hidden rounded-3xl border-(--space-line) shadow-sm transition-colors motion-safe:transition motion-safe:hover:-translate-y-0.5 hover:border-(--space-accent) hover:shadow-lg {{ $space['colors'] }}">
                    <div class="relative isolate flex flex-1 flex-col items-start overflow-hidden px-5 py-5 sm:px-7 sm:py-6">
                        <div class="pointer-events-none absolute -top-28 -right-28 -z-10 size-72 rounded-full border border-(--space-line) bg-(--space-tint)" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -top-32 -right-17 -z-10 size-72 rounded-full border border-(--space-line)/65" aria-hidden="true"></div>
                        <x-ui.icon :name="$space['icon']" class="pointer-events-none absolute top-5 right-6 -z-10 size-21 -rotate-12 text-(--space-accent) opacity-[0.09] sm:right-8 sm:size-26" />

                        <span class="grid size-12 place-items-center rounded-2xl bg-(--space-accent) text-white shadow-sm sm:size-13">
                            <x-ui.icon :name="$space['icon']" class="size-6" />
                        </span>
                        <h2 class="mt-4 text-xl font-semibold leading-tight tracking-tight text-ink sm:text-[1.65rem]">{{ $space['title'] }}</h2>
                        <p class="mt-1.5 max-w-[40ch] text-sm leading-relaxed text-muted sm:text-[0.95rem]">{{ $space['description'] }}</p>
                    </div>

                    <div class="flex items-center justify-between gap-3 bg-(--space-accent) px-5 py-3 text-sm font-semibold text-white sm:px-7">
                        {{ $space['action'] }}
                        <span class="grid size-9 shrink-0 place-items-center rounded-full border border-white/30 bg-white/10 text-white motion-safe:transition-transform motion-safe:group-hover:translate-x-0.5">
                            <x-ui.icon name="arrow-right" class="size-4" />
                        </span>
                    </div>
                </a>
            @endforeach
        </nav>
    </main>
</body>
</html>
