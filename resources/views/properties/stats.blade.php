@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Statistiques du marché immobilier</h2>
    <p>Analyse simple des biens enregistrés dans la base de données Y-Plaza.</p>
</div>

<div class="grid">
    <div class="card">
        <h3>Total des biens</h3>
        <p style="font-size: 28px; font-weight: bold;">{{ $totalProperties }}</p>
    </div>

    <div class="card">
        <h3>Prix moyen</h3>
        <p style="font-size: 28px; font-weight: bold;">
            {{ number_format($averagePrice ?? 0, 0, ',', ' ') }} €
        </p>
    </div>

    <div class="card">
        <h3>Surface moyenne</h3>
        <p style="font-size: 28px; font-weight: bold;">
            {{ number_format($averageSurface ?? 0, 0, ',', ' ') }} m²
        </p>
    </div>
</div>

<div class="grid">
    <div class="card">
        <h3>Biens par statut</h3>
        @forelse($byStatus as $item)
            <p>{{ ucfirst($item->status) }} : <strong>{{ $item->total }}</strong></p>
        @empty
            <p>Aucune donnée.</p>
        @endforelse
    </div>

    <div class="card">
        <h3>Biens par type</h3>
        @forelse($byType as $item)
            <p>{{ ucfirst($item->type) }} : <strong>{{ $item->total }}</strong></p>
        @empty
            <p>Aucune donnée.</p>
        @endforelse
    </div>

    <div class="card">
        <h3>Top villes</h3>
        @forelse($topCities as $city)
            <p>
                {{ $city->city }} :
                <strong>{{ $city->total }}</strong> bien(s),
                prix moyen {{ number_format($city->average_price, 0, ',', ' ') }} €
            </p>
        @empty
            <p>Aucune donnée.</p>
        @endforelse
    </div>
</div>
@endsection
