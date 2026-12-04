<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Location;
use App\Models\MaintenanceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MaintenanceRequestController extends Controller
{
    public function index(): View
    {
        $query = MaintenanceRequest::with(['asset', 'location', 'reporter'])->latest();

        if (! $this->isManager()) {
            $query->where('reported_by', Auth::id());
        }

        return view('maintenance-requests.index', [
            'requests' => $query->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('maintenance-requests.create', [
            'assets' => Asset::with('location')->orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $this->validateAssetLocation($data['asset_id'] ?? null, $data['location_id']);

        $data['request_code'] = $this->generateCode();
        $data['reported_by'] = Auth::id();
        $data['status'] = 'pending';

        MaintenanceRequest::create($data);

        return redirect()->route('maintenance-requests.index')->with('success', 'Permintaan perbaikan berhasil dikirim.');
    }

    public function show(MaintenanceRequest $maintenanceRequest): View
    {
        abort_unless(
            $this->isManager() || $maintenanceRequest->reported_by === Auth::id(),
            403
        );

        return view('maintenance-requests.show', [
            'maintenanceRequest' => $maintenanceRequest->load(['asset', 'location', 'reporter', 'reviewer', 'workOrder']),
        ]);
    }

    public function edit(MaintenanceRequest $maintenanceRequest): View
    {
        $this->authorizeManager();

        return view('maintenance-requests.edit', [
            'maintenanceRequest' => $maintenanceRequest,
            'assets' => Asset::with('location')->orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'canUpdateStatus' => ! $maintenanceRequest->workOrder()->withTrashed()->exists(),
        ]);
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        $this->authorizeManager();
        $canUpdateStatus = ! $maintenanceRequest->workOrder()->withTrashed()->exists();
        $data = $request->validate($this->rules(true, $canUpdateStatus));
        $this->validateAssetLocation($data['asset_id'] ?? null, $data['location_id']);

        if ($canUpdateStatus) {
            $data['reviewed_by'] = Auth::id();
            $data['reviewed_at'] = now();

            if ($data['status'] !== 'rejected') {
                $data['rejection_reason'] = null;
            }
        }

        $maintenanceRequest->update($data);

        return redirect()->route('maintenance-requests.show', $maintenanceRequest)
            ->with('success', 'Permintaan perbaikan berhasil diperbarui.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        $this->authorizeManager();
        $maintenanceRequest->delete();

        return redirect()->route('maintenance-requests.index')->with('success', 'Permintaan berhasil diarsipkan.');
    }

    private function rules(bool $manager = false, bool $canUpdateStatus = true): array
    {
        $rules = [
            'asset_id' => ['nullable', 'integer', 'exists:assets,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
        ];

        if ($manager) {
            if ($canUpdateStatus) {
                $rules['status'] = ['required', Rule::in(['pending', 'approved', 'rejected'])];
                $rules['rejection_reason'] = ['nullable', 'required_if:status,rejected', 'string'];
            } else {
                $rules['status'] = ['prohibited'];
                $rules['rejection_reason'] = ['prohibited'];
            }
        }

        return $rules;
    }

    private function validateAssetLocation(?int $assetId, int $locationId): void
    {
        if ($assetId && Asset::whereKey($assetId)->value('location_id') !== $locationId) {
            throw ValidationException::withMessages([
                'asset_id' => 'Aset harus berada di lokasi yang dipilih.',
            ]);
        }
    }

    private function generateCode(): string
    {
        do {
            $code = 'REQ-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (MaintenanceRequest::where('request_code', $code)->exists());

        return $code;
    }

    private function isManager(): bool
    {
        return in_array(Auth::user()?->role?->slug, ['admin', 'facility-manager'], true);
    }

    private function authorizeManager(): void
    {
        abort_unless($this->isManager(), 403);
    }
}
