@extends('layouts.app')
@section('title', 'Ajouter un utilisateur')

@section('content')
    @include('users.form', ['user' => null])
@endsection
