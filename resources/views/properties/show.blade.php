@extends('layouts.app')

@section('content')
<div class="card">
    @if($property->image_url)
        <img class="property-img" src="{{ $property->image_url }}" alt="{{ $property->title }}">
    @endif

    <h2>{{ $property->title }}</h2>

    <p><strong>Prix :</strong> {{ number_format($property->price, 0, ',', ' ') }} €</p>
    <p><strong>Ville :</strong> {{ $property->city }}</p>
    <p><strong>Adresse :</strong> {{ $property->address ?? 'Non renseignée' }}</p>
    <p><strong>Surface :</strong> {{ $property->surface }} m²</p>
    <p><strong>Pièces :</strong> {{ $property->rooms }}</p>
    <p><strong>Type :</strong> {{ ucfirst($property->type) }}</p>
    <p><strong>Statut :</strong> {{ ucfirst($property->status) }}</p>

    <h3>Description</h3>
    <p>{{ $property->description }}</p>

    <div class="actions">
        <a class="btn btn-secondary" href="{{ route('properties.index') }}">Retour</a>
        <a class="btn" href="{{ route('properties.edit', $property) }}">Modifier</a>
    </div>
</div>

<div class="card">
    <h3>Demander une visite</h3>
    <p>Remplissez ce formulaire pour être recontacté par une agence Y-Plaza.</p>

    <form method="POST" action="{{ route('properties.visit-request', $property) }}">
        @csrf

        <label>Prénom</label>
        <input type="text" name="firstname" value="{{ old('firstname') }}" required>

        <label>Nom</label>
        <input type="text" name="lastname" value="{{ old('lastname') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">

        <label>Message</label>
        <textarea name="message" rows="4" placeholder="Je souhaite visiter ce bien...">{{ old('message') }}</textarea>

        <button class="btn btn-success" type="submit">Envoyer la demande</button>
    </form>
</div>
@endsection
