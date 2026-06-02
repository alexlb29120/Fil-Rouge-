@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Modifier le bien</h2>

    <form method="POST" action="{{ route('properties.update', $property) }}">
        @csrf
        @method('PUT')

        @include('properties.form')

        <button class="btn btn-success" type="submit">Mettre à jour</button>
        <a class="btn btn-secondary" href="{{ route('properties.index') }}">Retour</a>
    </form>
</div>
@endsection
