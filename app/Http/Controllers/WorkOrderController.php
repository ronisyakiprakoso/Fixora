<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceRequest;
use App\Models\Technician;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function index(): View
    {
        $query = WorkOrder::with(['maintenanceRequest.asset', 'technician.user', 'creator'])->latest();

        if ($this->isTechnician() && ! $this->isManager()) {
            $query->whereHas('technician', fn ($technicians) => $technicians->where('user_id', Auth::id()));
        }

        return view('work-orders.index', [
            'workOrders' => $query->paginate(12),
            'canManage' => $this->isManager(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeManager();

        return view('work-orders.create', [
            'requests' => MaintenanceRequest::whereDoesntHave('workOrder')
                ->with(['asset', 'location'])
                ->latest()
                ->get(),
            'technicians' => Technician::where('employment_status', 'active')->orderBy('name')->get(),
            'selectedRequestId' => $request->integer('request_id'),
            'canManage' => $this->isManager(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManager();
        $data = $request->validate([
            'maintenance_request_id' => ['required', 'integer', 'exists:maintenance_requests,id', Rule::unique('work_orders')],
            'technician_id' => ['nullable', 'integer', 'exists:technicians,id'],
            'status' => ['required', Rule::in(['open', 'assigned'])],
            'scheduled_start_at' => ['nullable', 'date'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        if (
            ! empty($data['technician_id'])
            && ! Technician::whereKey($data['technician_id'])
                ->where('employment_status', 'active')
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'technician_id' => 'Work order hanya dapat diberikan kepada teknisi aktif.',
            ]);
        }

        if ($data['status'] === 'assigned' && empty($data['technician_id'])) {
            throw ValidationException::withMessages([
                'technician_id' => 'Pilih teknisi untuk work order berstatus ditugaskan.',
            ]);
        }
        if (! empty($data['technician_id'])) {
            $data['status'] = 'assigned';
        }

        $maintenanceRequest = MaintenanceRequest::findOrFail($data['maintenance_request_id']);
        $workOrder = DB::transaction(function () use ($data, $maintenanceRequest): WorkOrder {
            $workOrder = WorkOrder::create([
                ...$data,
                'work_order_code' => $this->generateCode(),
                'created_by' => Auth::id(),
                'title' => $maintenanceRequest->title,
                'description' => $data['description'] ?? $maintenanceRequest->description,
            ]);
            $maintenanceRequest->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            return $workOrder;
        });

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Work order berhasil dibuat.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $this->authorizeWorkOrder($workOrder);

        return view('work-orders.show', [
            'workOrder' => $workOrder->load([
                'maintenanceRequest.asset',
                'maintenanceRequest.location',
                'technician.user',
                'creator',
                'maintenanceLogs.user',
                'sparePartUsages.sparePart',
            ]),
            'canManage' => $this->isManager(),
        ]);
    }

    public function edit(WorkOrder $workOrder): View
    {
        $this->authorizeWorkOrder($workOrder);

        return view('work-orders.edit', [
            'workOrder' => $workOrder,
            'technicians' => Technician::withTrashed()
                ->where(function ($query) use ($workOrder): void {
                    $query->where(function ($query): void {
                        $query->where('employment_status', 'active')
                            ->whereNull('deleted_at');
                    });

                    if ($workOrder->technician_id) {
                        $query->orWhere('id', $workOrder->technician_id);
                    }
                })
                ->orderBy('name')
                ->get(),
            'canManage' => $this->isManager(),
            'statusOptions' => $this->statusOptions($workOrder),
        ]);
    }

    public function update(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $this->authorizeWorkOrder($workOrder);
        $statusOptions = $this->statusOptions($workOrder);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys($statusOptions))],
            'technician_id' => [$this->isManager() ? 'nullable' : 'prohibited', 'integer', 'exists:technicians,id'],
            'scheduled_start_at' => [$this->isManager() ? 'nullable' : 'prohibited', 'nullable', 'date'],
            'estimated_cost' => [$this->isManager() ? 'nullable' : 'prohibited', 'nullable', 'numeric', 'min:0'],
            'actual_cost' => ['nullable', 'numeric', 'min:0'],
            'completion_notes' => ['nullable', 'string'],
            'cancellation_reason' => [
                $this->isManager() ? 'nullable' : 'prohibited',
                'required_if:status,cancelled',
                'string',
                'max:2000',
            ],
            'description' => [$this->isManager() ? 'nullable' : 'prohibited', 'nullable', 'string'],
        ]);

        $oldStatus = $workOrder->status;
        $newStatus = $data['status'];
        $cancellationReason = $data['cancellation_reason'] ?? null;
        unset($data['cancellation_reason']);
        $technicianId = array_key_exists('technician_id', $data)
            ? $data['technician_id']
            : $workOrder->technician_id;

        if (
            $this->isManager()
            && ! empty($data['technician_id'])
            && (int) $data['technician_id'] !== (int) $workOrder->technician_id
            && ! Technician::whereKey($data['technician_id'])
                ->where('employment_status', 'active')
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'technician_id' => 'Work order hanya dapat diberikan kepada teknisi aktif.',
            ]);
        }

        if ($this->isManager() && $newStatus === 'open' && ! empty($technicianId)) {
            $data['status'] = 'assigned';
            $newStatus = 'assigned';
        }
        if ($this->isManager() && $newStatus === 'assigned' && empty($technicianId)) {
            throw ValidationException::withMessages([
                'technician_id' => 'Pilih teknisi untuk work order berstatus ditugaskan.',
            ]);
        }

        $now = now();

        if ($newStatus === 'in_progress' && ! $workOrder->started_at) {
            $data['started_at'] = $now;
        }
        if (in_array($newStatus, ['completed', 'verified'], true) && ! $workOrder->completed_at) {
            $data['completed_at'] = $now;
        }
        if ($newStatus === 'verified') {
            $data['verified_by'] = Auth::id();
            $data['verified_at'] = $now;
        }
        if (! $this->isManager()) {
            unset($data['technician_id'], $data['scheduled_start_at'], $data['estimated_cost'], $data['description']);
        }

        DB::transaction(function () use ($workOrder, $data, $oldStatus, $newStatus, $cancellationReason): void {
            $workOrder->update($data);

            if ($oldStatus !== $newStatus) {
                $requestStatus = match ($newStatus) {
                    'open' => 'pending',
                    'assigned' => 'approved',
                    'in_progress' => 'in_progress',
                    'completed', 'verified' => 'completed',
                    'cancelled' => 'rejected',
                };
                $workOrder->maintenanceRequest()->update(['status' => $requestStatus]);

                MaintenanceLog::create([
                    'work_order_id' => $workOrder->id,
                    'user_id' => Auth::id(),
                    'log_type' => 'status_change',
                    'description' => "Status changed from {$oldStatus} to {$newStatus}.",
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'logged_at' => now(),
                ]);
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'work_order.status_changed',
                    'subject_type' => WorkOrder::class,
                    'subject_id' => $workOrder->id,
                    'description' => "Work order {$workOrder->work_order_code} changed to {$newStatus}.",
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            if ($newStatus === 'cancelled') {
                $workOrder->maintenanceRequest()->update([
                    'rejection_reason' => $cancellationReason,
                ]);
            }
        });

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Work order berhasil diperbarui.');
    }

    public function destroy(WorkOrder $workOrder): RedirectResponse
    {
        $this->authorizeManager();
        $workOrder->delete();

        return redirect()->route('work-orders.index')->with('success', 'Work order berhasil diarsipkan.');
    }

    private function generateCode(): string
    {
        do {
            $code = 'WO-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (WorkOrder::where('work_order_code', $code)->exists());

        return $code;
    }

    private function isManager(): bool
    {
        return in_array(Auth::user()?->role?->slug, ['admin', 'facility-manager'], true);
    }

    private function isTechnician(): bool
    {
        return Auth::user()?->role?->slug === 'technician';
    }

    /**
     * @return array<string, string>
     */
    private function statusOptions(WorkOrder $workOrder): array
    {
        if ($this->isManager()) {
            return match ($workOrder->status) {
                'open' => [
                    'open' => 'Terbuka',
                    'assigned' => 'Ditugaskan',
                    'cancelled' => 'Dibatalkan',
                ],
                'assigned' => [
                    'open' => 'Terbuka',
                    'assigned' => 'Ditugaskan',
                    'cancelled' => 'Dibatalkan',
                ],
                'in_progress' => [
                    'in_progress' => 'Diproses',
                    'cancelled' => 'Dibatalkan',
                ],
                'completed' => [
                    'completed' => 'Selesai',
                    'verified' => 'Diverifikasi',
                ],
                'verified' => ['verified' => 'Diverifikasi'],
                'cancelled' => ['cancelled' => 'Dibatalkan'],
                default => [],
            };
        }

        return match ($workOrder->status) {
            'assigned' => [
                'in_progress' => 'Mulai pekerjaan',
                'completed' => 'Selesai',
            ],
            'in_progress' => [
                'in_progress' => 'Diproses',
                'completed' => 'Selesai',
            ],
            'completed' => ['completed' => 'Selesai'],
            'verified' => ['verified' => 'Diverifikasi'],
            'cancelled' => ['cancelled' => 'Dibatalkan'],
            default => [],
        };
    }

    private function authorizeManager(): void
    {
        abort_unless($this->isManager(), 403);
    }

    private function authorizeWorkOrder(WorkOrder $workOrder): void
    {
        if ($this->isManager()) {
            return;
        }

        abort_unless(
            $this->isTechnician() && $workOrder->technician?->user_id === Auth::id(),
            403
        );
    }
}
