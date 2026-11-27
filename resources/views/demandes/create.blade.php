@extends('layouts.apprh')
@section('title', 'Nouvelle demande de congé')

@section('content')
    @include('demandes.form', ['demande' => null])
@endsection
