<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\VisitRequest;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query();

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->latest()->get();

        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'city' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'surface' => 'required|integer|min:1',
            'rooms' => 'required|integer|min:1',
            'type' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'image_url' => 'nullable|string|max:255',
        ]);

        Property::create($data);

        return redirect()->route('properties.index')->with('success', 'Bien ajouté avec succès.');
    }

    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'city' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'surface' => 'required|integer|min:1',
            'rooms' => 'required|integer|min:1',
            'type' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'image_url' => 'nullable|string|max:255',
        ]);

        $property->update($data);

        return redirect()->route('properties.index')->with('success', 'Bien modifié avec succès.');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Bien supprimé avec succès.');
    }

    public function stats()
    {
        $totalProperties = Property::count();
        $averagePrice = Property::avg('price');
        $averageSurface = Property::avg('surface');

        $byStatus = Property::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $byType = Property::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->orderByDesc('total')
            ->get();

        $topCities = Property::selectRaw('city, COUNT(*) as total, AVG(price) as average_price')
            ->groupBy('city')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('properties.stats', compact(
            'totalProperties',
            'averagePrice',
            'averageSurface',
            'byStatus',
            'byType',
            'topCities'
        ));
    }

    public function storeVisitRequest(Request $request, Property $property)
    {
        $data = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'message' => 'nullable|string',
        ]);

        $data['property_id'] = $property->id;

        VisitRequest::create($data);

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Votre demande de visite a bien été enregistrée.');
    }

    public function visitRequests()
    {
        $visitRequests = VisitRequest::with('property')
            ->latest()
            ->get();

        return view('visit_requests.index', compact('visitRequests'));
    }
}
