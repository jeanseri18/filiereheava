@extends('layouts.app')
@section('title', 'Modifier le service ou le département')

@section('content')
    @include('services.form', ['service' => $service])
@endsection
