@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Biens immobiliers disponibles</h2>
    <p>Plateforme centralisée Y-Plaza pour la vente et l’achat de biens immobiliers.</p>

    <form method="GET" action="{{ route('properties.index') }}" class="filters">
        <div>
            <label>Ville</label>
            <input type="text" name="city" value="{{ request('city') }}" placeholder="Ex : Aix-en-Provence">
        </div>

        <div>
            <label>Type</label>
            <select name="type">
                <option value="">Tous</option>
                <option value="appartement" @selected(request('type') === 'appartement')>Appartement</option>
                <option value="maison" @selected(request('type') === 'maison')>Maison</option>
                <option value="terrain" @selected(request('type') === 'terrain')>Terrain</option>
                <option value="local" @selected(request('type') === 'local')>Local professionnel</option>
            </select>
        </div>

        <div>
            <label>Statut</label>
            <select name="status">
                <option value="">Tous</option>
                <option value="disponible" @selected(request('status') === 'disponible')>Disponible</option>
                <option value="reserve" @selected(request('status') === 'reserve')>Réservé</option>
                <option value="vendu" @selected(request('status') === 'vendu')>Vendu</option>
            </select>
        </div>

        <div>
            <label>Prix max</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Ex : 300000">
        </div>

        <div>
            <button class="btn" type="submit">Filtrer</button>
            <a class="btn btn-secondary" href="{{ route('properties.index') }}">Reset</a>
        </div>
    </form>
</div>

<div class="grid">
    @forelse($properties as $property)
        <div class="card">
            @if($property->image_url)
                <img class="property-img" src="{{ $property->image_url }}" alt="{{ $property->title }}">
            @else
                <div class="property-img"></div>
            @endif

            <h3>{{ $property->title }}</h3>
            <p><strong>{{ number_format($property->price, 0, ',', ' ') }} €</strong></p>
            <p>{{ $property->city }} — {{ $property->surface }} m² — {{ $property->rooms }} pièces</p>
            <p>
                <span class="badge">{{ ucfirst($property->type) }}</span>
                <span class="badge">{{ ucfirst($property->status) }}</span>
            </p>

            <div class="actions">
                <a class="btn" href="{{ route('properties.show', $property) }}">Voir</a>
                <a class="btn btn-secondary" href="{{ route('properties.edit', $property) }}">Modifier</a>

                <form method="POST" action="{{ route('properties.destroy', $property) }}" onsubmit="return confirm('Supprimer ce bien ?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Supprimer</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <p>Aucun bien trouvé.</p>
        </div>
    @endforelse
</div>
@endsection
