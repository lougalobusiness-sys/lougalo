<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdvertisementPrice;
use Illuminate\Http\Request;

class AdvertisementPriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prices = AdvertisementPrice::orderBy('duration_days')->get();
        return view('admin.advertisement-prices.index', compact('prices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.advertisement-prices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'duration_days' => 'required|integer|min:1|unique:advertisement_prices,duration_days',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        AdvertisementPrice::create($validated);

        return redirect()->route('admin.advertisement-prices.index')
            ->with('success', 'Tarif publicitaire créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AdvertisementPrice $advertisementPrice)
    {
        return view('admin.advertisement-prices.show', compact('advertisementPrice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdvertisementPrice $advertisementPrice)
    {
        return view('admin.advertisement-prices.edit', compact('advertisementPrice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdvertisementPrice $advertisementPrice)
    {
        $validated = $request->validate([
            'duration_days' => 'required|integer|min:1|unique:advertisement_prices,duration_days,' . $advertisementPrice->id,
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $advertisementPrice->update($validated);

        return redirect()->route('admin.advertisement-prices.index')
            ->with('success', 'Tarif publicitaire mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdvertisementPrice $advertisementPrice)
    {
        // Désactiver plutôt que supprimer
        $advertisementPrice->update(['is_active' => false]);

        return redirect()->route('admin.advertisement-prices.index')
            ->with('success', 'Tarif publicitaire désactivé avec succès.');
    }
}
