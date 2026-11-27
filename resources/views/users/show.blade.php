@extends('layouts.app')
@section('title', 'Profil de '.$employee->nom)

@section('content')
    <div class="ui-page mx-auto max-w-6xl">
        <x-ui.page-heading title="Profil utilisateur" :back-href="route('users.index')" back-label="Utilisateurs" />
        <x-ui.feedback />

        <section aria-labelledby="employee-name" class="flex flex-wrap items-center justify-between gap-6 rounded-2xl bg-linear-to-br from-brand-900 via-brand-800 to-brand-700 p-5 text-white sm:p-7">
            <x-ui.profile-identity :employee="$employee" />
            <a href="{{ route('users.edit', $employee) }}" class="ui-button bg-white text-brand-950 hover:bg-slate-50">
                <x-ui.icon name="edit" class="size-4" /> Modifier le compte
            </a>
        </section>

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
            @include('users.profile.professional')
            @include('users.profile.access')
        </div>
    </div>
@endsection
