<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        return view('buildings.index', [
            'buildings' => Building::withCount('locations')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('buildings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Building::create($request->validate($this->rules()));

        return redirect()->route('buildings.index')->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function show(Building $building): View
    {
        return view('buildings.show', [
            'building' => $building->load('locations'),
        ]);
    }

    public function edit(Building $building): View
    {
        return view('buildings.edit', ['building' => $building]);
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $building->update($request->validate($this->rules($building)));

        return redirect()->route('buildings.index')->with('success', 'Data gedung berhasil diperbarui.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        $building->delete();

        return redirect()->route('buildings.index')->with('success', 'Gedung berhasil diarsipkan.');
    }

    private function rules(?Building $building = null): array
    {
        return [
            'building_code' => ['required', 'string', 'max:255', Rule::unique('buildings')->ignore($building?->id)],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'description' => ['nullable', 'string'],
        ];
    }
}
