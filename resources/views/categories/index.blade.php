@extends('layouts.apprh')
@section('title', 'Catégories')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Catégories">
            <x-slot:actions>
                <a href="{{ route('categories.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter une catégorie
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
                <x-ui.data-table>
                    <table class="ui-table">
                        <thead>
                            <tr>
                        <th>Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $categorie)
                        <tr>
                            <td>{{ $categorie->nom }}</td>

                            <td>
                            <a href="{{ route('categories.edit', $categorie->id) }}" class="ui-button ui-button-secondary ui-button-small">Modifier</a>

                                <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST">
                                    @csrf @method('DELETE')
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
