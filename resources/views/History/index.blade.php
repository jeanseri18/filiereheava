@extends('layouts.app')
@section('title', 'Historique')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Historique" />
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table>
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Action</th>
                            <th>Document</th>
                            <th>Utilisateur</th>
                            <th>Date de l'Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($histories as $history)
                            <tr>
                                <td>{{ $history->id }}</td>
                                <td>{{ $history->action }}</td>
                                <td>{{ $history->document->nom ?? 'N/A' }}</td>
                                <td>{{ $history->user->nom ?? '—' }}</td>
                                <td>{{ $history->action_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-ui.data-table>
        </section>
    </div>
@endsection
