@extends('layouts.apprh')
@section('title', 'Sous-catégories')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Sous-catégories">
            <x-slot:actions>
                <a href="{{ route('sous-categories.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter une sous-catégorie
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
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sousCategories as $sousCategorie)
                        <tr>
                            <td>{{ $sousCategorie->nom }}</td>
                            <td>{{ $sousCategorie->categorie->nom }}</td>
                            <td>
                            <a href="{{ route('sous-categories.edit', $sousCategorie->id) }}" class="ui-button ui-button-secondary ui-button-small">Modifier</a>

                                <form action="{{ route('sous-categories.destroy', $sousCategorie->id) }}" method="POST">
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
