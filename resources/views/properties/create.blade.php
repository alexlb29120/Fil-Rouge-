@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Ajouter un bien immobilier</h2>

    <form method="POST" action="{{ route('properties.store') }}">
        @csrf

        @include('properties.form')

        <button class="btn btn-success" type="submit">Enregistrer</button>
        <a class="btn btn-secondary" href="{{ route('properties.index') }}">Retour</a>
    </form>
</div>
@endsection
