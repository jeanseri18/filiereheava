@extends('layouts.app')
@section('title', 'Ajouter un dossier')

@section('content')
    @include('documents.form', ['document' => null])
@endsection
