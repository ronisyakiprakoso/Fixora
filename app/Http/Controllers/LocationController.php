<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        return view('locations.index', [
            'locations' => Location::with('building')->withCount('assets')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('locations.create', [
            'buildings' => Building::orderBy('name')->get(),
            'location' => new Location(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $location = Location::create($request->validate($this->rules($request)));
        $location->update(['location_code' => $request->input('location_code')]);

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function show(Location $location): View
    {
        return view('locations.show', [
            'location' => $location->load(['building', 'assets.category']),
        ]);
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', [
            'location' => $location,
            'buildings' => Building::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $location->update($request->validate($this->rules($request, $location)));

        return redirect()->route('locations.index')->with('success', 'Data lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diarsipkan.');
    }

    private function rules(Request $request, ?Location $location = null): array
    {
        return [
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'location_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('locations', 'location_code')
                    ->where('building_id', $request->input('building_id'))
                    ->ignore($location?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'floor' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }
}
