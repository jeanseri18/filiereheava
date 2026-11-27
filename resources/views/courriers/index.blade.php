@extends('layouts.app')
@section('title', 'Courriers')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Courriers">
            <x-slot:actions>
                <a href="{{ route('courriers.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un courrier
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
                <x-ui.data-table>
                    <table class="ui-table">
                        <thead>
                            <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Type</th>

                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courriers as $courrier)
                    <tr>
                        <td>{{ $courrier->id }}</td>
                        <td>{{ $courrier->title }}</td>
                        <td>{{ $courrier->type }}</td>
                        <td>
                        <a href="{{ route('courriers.show', $courrier->id) }}" class="ui-button ui-button-secondary ui-button-small">                                <x-ui.icon name="eye" class="inline size-4 me-1" />Voir le courrier</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                </x-ui.data-table>
        </section>
    </div>
@endsection
