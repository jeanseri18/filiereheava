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

    <main class="mx-auto max-w-6xl space-y-6 px-5 py-7 sm:px-8 sm:py-12">
        <section class="relative isolate overflow-hidden rounded-3xl bg-brand-600 px-6 py-10 text-white sm:px-12 sm:py-14" aria-labelledby="space-title">
            <div class="pointer-events-none absolute -top-34 -right-10 -z-10 size-112 rounded-full border border-white/25" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-47 -right-23 -z-10 size-138 rounded-full border border-white/25" aria-hidden="true"></div>
            <p class="text-sm leading-relaxed font-medium">Bonjour, {{ auth()->user()->nom }}.</p>
            <h1 id="space-title" class="mt-3 max-w-2xl text-[2.15rem] leading-tight font-semibold tracking-tight sm:text-5xl">Choisir un espace</h1>
            <p class="mt-3 max-w-md text-sm leading-relaxed sm:text-base">Accédez à la gestion documentaire ou aux services des ressources humaines de la FPH-CI.</p>
        </section>

        <div class="grid gap-5 md:grid-cols-2">
            <a href="{{ route('dashboard') }}" class="ui-card group flex flex-col overflow-hidden transition hover:border-brand-300 hover:shadow-md">
                <div class="flex flex-1 items-start gap-4 px-5 py-6 sm:px-7 sm:py-8">
                    <span class="ui-icon-box size-12 rounded-2xl"><x-ui.icon name="folder" class="size-6" /></span>
                    <div>
                        <h2 class="text-lg leading-tight font-semibold tracking-tight text-ink sm:text-xl">Gestion des documents</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">Consulter, partager et archiver les documents.</p>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-3 border-t border-line bg-brand-700 px-5 py-3.5 text-sm font-semibold text-white transition group-hover:bg-brand-800 sm:px-7">
                    Accéder aux documents <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                </div>
            </a>
            <a href="{{ route('dashboardrh') }}" class="ui-card group flex flex-col overflow-hidden transition hover:border-brand-300 hover:shadow-md">
                <div class="flex flex-1 items-start gap-4 px-5 py-6 sm:px-7 sm:py-8">
                    <span class="ui-icon-box size-12 rounded-2xl"><x-ui.icon name="users" class="size-6" /></span>
                    <div>
                        <h2 class="text-lg leading-tight font-semibold tracking-tight text-ink sm:text-xl">Ressources humaines</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">Retrouver les demandes, les attestations et les dossiers du personnel.</p>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-3 border-t border-line bg-brand-700 px-5 py-3.5 text-sm font-semibold text-white transition group-hover:bg-brand-800 sm:px-7">
                    Accéder aux services RH <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                </div>
            </a>
        </div>
    </main>
</body>
</html>
