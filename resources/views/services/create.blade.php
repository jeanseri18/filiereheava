@extends('layouts.app')
@section('title', 'Ajouter un service ou un département')

@section('content')
    @include('services.form', ['service' => null])
@endsection
