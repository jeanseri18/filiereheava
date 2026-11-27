@extends('layouts.app')
@section('title', 'Services ou départements')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Services ou départements">
            <x-slot:actions>
                <a href="{{ route('services.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un service ou un département
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
                <x-ui.data-table>
                    <table class="ui-table">
                        <thead>
                            <tr>
                        <th width="10%">ID</th>
                        <th>Nom</th>
                        <th width="30%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>{{ $service->nom }}</td>
                        <td>
                            <a href="{{ route('services.edit', $service) }}" class="ui-button ui-button-secondary">Modifier</a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ui-button ui-button-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                </x-ui.data-table>
        </section>
    </div>
@endsection
