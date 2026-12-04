<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(): View
    {
        return view('assets.index', [
            'assets' => Asset::with(['category', 'location.building'])
                ->latest()
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('assets.create', $this->formOptions() + ['asset' => new Asset()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Asset::create($request->validate($this->rules()));

        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Asset $asset): View
    {
        return view('assets.show', [
            'asset' => $asset->load(['category', 'location.building', 'maintenanceRequests']),
        ]);
    }

    public function edit(Asset $asset): View
    {
        return view('assets.edit', $this->formOptions() + ['asset' => $asset]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $asset->update($request->validate($this->rules($asset)));

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Aset berhasil diarsipkan.');
    }

    private function formOptions(): array
    {
        return [
            'categories' => AssetCategory::orderBy('name')->get(),
            'locations' => Location::with('building')->orderBy('name')->get(),
        ];
    }

    private function rules(?Asset $asset = null): array
    {
        return [
            'asset_code' => ['required', 'string', 'max:255', Rule::unique('assets')->ignore($asset?->id)],
            'name' => ['required', 'string', 'max:255'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'asset_category_id' => ['required', 'integer', 'exists:asset_categories,id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('assets')->ignore($asset?->id)],
            'purchase_date' => ['nullable', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'warranty_expires_at' => ['nullable', 'date'],
            'condition' => ['required', Rule::in(['good', 'fair', 'poor', 'damaged'])],
            'status' => ['required', Rule::in(['active', 'maintenance', 'inactive'])],
            'description' => ['nullable', 'string'],
        ];
    }
}
