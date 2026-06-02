@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Demandes de visite</h2>
    <p>Liste des demandes envoyées par les clients depuis les fiches de biens.</p>
</div>

<div class="card">
    @if($visitRequests->count() > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:left; padding: 10px; border-bottom: 1px solid #ddd;">Client</th>
                    <th style="text-align:left; padding: 10px; border-bottom: 1px solid #ddd;">Contact</th>
                    <th style="text-align:left; padding: 10px; border-bottom: 1px solid #ddd;">Bien</th>
                    <th style="text-align:left; padding: 10px; border-bottom: 1px solid #ddd;">Statut</th>
                    <th style="text-align:left; padding: 10px; border-bottom: 1px solid #ddd;">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visitRequests as $request)
                    <tr>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            {{ $request->firstname }} {{ $request->lastname }}
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            {{ $request->email }}<br>
                            {{ $request->phone ?? 'Téléphone non renseigné' }}
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            @if($request->property)
                                <a href="{{ route('properties.show', $request->property) }}">
                                    {{ $request->property->title }}
                                </a>
                            @else
                                Bien supprimé
                            @endif
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            <span class="badge">{{ ucfirst($request->status) }}</span>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">
                            {{ $request->created_at->format('d/m/Y H:i') }}
                        </td>
                    </tr>

                    @if($request->message)
                        <tr>
                            <td colspan="5" style="padding: 10px 10px 20px 10px; border-bottom: 1px solid #ddd; color: #475569;">
                                <strong>Message :</strong> {{ $request->message }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucune demande de visite pour le moment.</p>
    @endif
</div>
@endsection
