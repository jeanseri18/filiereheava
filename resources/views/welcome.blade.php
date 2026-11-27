<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head', ['title' => 'Connexion'])
</head>
<body class="min-h-dvh bg-white">
    <main class="grid min-h-dvh lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
        <aside class="relative hidden overflow-hidden bg-brand-600 text-white lg:flex lg:flex-col lg:justify-between lg:p-14 xl:p-20">
            <div class="pointer-events-none absolute -right-24 -top-28 size-[28rem] rounded-full border border-white/20" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-40 -top-44 size-[36rem] rounded-full border border-white/20" aria-hidden="true"></div>
            <img src="{{ asset('logobg.png') }}" alt="FPH-CI" width="540" height="173" class="relative h-auto w-48">
            <div class="relative">
                <span class="mb-7 inline-flex rounded-2xl border border-white/15 bg-white/10 p-3.5 text-white">
                    <x-ui.icon name="archive" class="size-7" />
                </span>
                <p class="max-w-md text-4xl leading-tight font-semibold tracking-tight xl:text-5xl">Archivage numérique</p>
                <p class="mt-5 max-w-sm text-base leading-relaxed">Accédez à vos documents et aux services des ressources humaines de la FPH-CI.</p>
            </div>
        </aside>

        <section class="flex items-center justify-center px-6 py-12 sm:px-12 lg:px-16" aria-labelledby="login-title">
            <div class="w-full max-w-sm">
                <img src="{{ asset('image.png') }}" alt="FPH-CI" width="869" height="314" class="mb-10 h-auto w-36 lg:hidden">
                <h1 id="login-title" class="text-3xl font-semibold tracking-tight text-slate-950">Connexion</h1>
                <p class="mt-2 text-sm text-slate-600">Utilisez votre compte pour accéder à l’espace FPH-CI.</p>

                <form action="{{ route('login.submit') }}" method="POST" class="mt-8 space-y-5">
                    @csrf
                    @if ($errors->any())
                        <div class="ui-alert ui-alert-danger" role="alert">
                            <x-ui.icon name="info" class="size-4" />
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div>
                        <label for="email" class="ui-label">Adresse e-mail</label>
                        <input type="email" id="email" name="email" class="ui-input" autocomplete="username"
                            value="{{ old('email') }}" @if ($errors->has('email')) aria-invalid="true" @endif required>
                    </div>
                    <div x-data="{ reveal: false }">
                        <label for="password" class="ui-label">Mot de passe</label>
                        <div class="relative">
                            <input type="password" x-bind:type="reveal ? 'text' : 'password'" id="password" name="password"
                                class="ui-input pr-12" autocomplete="current-password" required>
                            <button type="button" x-on:click="reveal = !reveal"
                                x-bind:aria-label="reveal ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                                x-bind:aria-pressed="reveal"
                                class="absolute inset-y-0 right-1 my-1 grid w-10 place-items-center rounded-lg text-slate-500 hover:text-brand-800"
                                aria-label="Afficher le mot de passe">
                                <span x-show="!reveal"><x-ui.icon name="eye" /></span>
                                <span x-show="reveal" x-cloak><x-ui.icon name="eye-off" /></span>
                            </button>
                        </div>
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="size-4 accent-brand-600" @checked(old('remember'))>
                        Se souvenir de moi
                    </label>
                    <button type="submit" class="ui-button ui-button-primary w-full justify-center">
                        Se connecter <x-ui.icon name="arrow-right" class="size-4" />
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
