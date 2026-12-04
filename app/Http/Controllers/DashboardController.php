<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceSchedule;
use App\Models\SparePart;
use App\Models\Technician;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $role = $user->role?->slug;
        $isManager = in_array($role, ['admin', 'facility-manager'], true);
        $isTechnician = $role === 'technician';
        $isEmployee = $role === 'employee';
        $technicianId = $isTechnician
            ? Technician::where('user_id', $user->id)->value('id')
            : null;

        $requests = MaintenanceRequest::query()->with(['asset', 'location', 'reporter']);
        if (! $isManager) {
            $requests->where('reported_by', $user->id);
        }

        $workOrders = WorkOrder::query()->with(['maintenanceRequest.asset', 'maintenanceRequest.location', 'technician']);
        if ($isTechnician) {
            $workOrders->whereHas('technician', fn (Builder $query) => $query->where('user_id', $user->id));
        } elseif (! $isManager) {
            $workOrders->whereHas('maintenanceRequest', fn (Builder $query) => $query->where('reported_by', $user->id));
        }

        $pendingCount = (clone $requests)->where('status', 'pending')->count();
        $activeWorkOrders = (clone $workOrders)->whereIn('status', ['open', 'assigned', 'in_progress']);
        $activeCount = (clone $activeWorkOrders)->count();
        $completedCount = (clone $workOrders)
            ->whereIn('status', ['completed', 'verified'])
            ->whereBetween('completed_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $attentionItems = collect();

        if ($isManager || $isTechnician) {
            (clone $activeWorkOrders)
                ->whereNotNull('scheduled_start_at')
                ->where('scheduled_start_at', '<', now())
                ->orderBy('scheduled_start_at')
                ->limit(5)
                ->get()
                ->each(function (WorkOrder $workOrder) use ($attentionItems): void {
                    $attentionItems->push([
                        'rank' => 0,
                        'badge' => 'overdue',
                        'badge_type' => 'status',
                        'title' => $workOrder->title,
                        'context' => implode(' · ', array_filter([
                            $workOrder->work_order_code,
                            $workOrder->maintenanceRequest?->asset?->name,
                        ])),
                        'date' => 'Jadwal '.($workOrder->scheduled_start_at?->locale('id')->translatedFormat('d M Y') ?? 'terlewat'),
                        'action' => 'Buka work order',
                        'url' => route('work-orders.show', $workOrder),
                    ]);
                });
        }

        if ($isManager) {
            (clone $requests)
                ->where('status', 'pending')
                ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                ->orderBy('created_at')
                ->limit(5)
                ->get()
                ->each(function (MaintenanceRequest $request) use ($attentionItems): void {
                    $attentionItems->push([
                        'rank' => $request->priority === 'urgent' ? 1 : 2,
                        'badge' => $request->priority === 'urgent' ? 'urgent' : 'pending',
                        'badge_type' => $request->priority === 'urgent' ? 'priority' : 'status',
                        'title' => $request->title,
                        'context' => implode(' · ', array_filter([
                            $request->asset?->name,
                            $request->location?->name,
                        ])),
                        'date' => 'Diajukan '.$request->created_at?->locale('id')->translatedFormat('d M Y'),
                        'action' => 'Tinjau',
                        'url' => route('maintenance-requests.show', $request),
                    ]);
                });
        } elseif (! $isTechnician && ! $isEmployee) {
            (clone $requests)
                ->where('status', 'pending')
                ->latest()
                ->limit(5)
                ->get()
                ->each(function (MaintenanceRequest $request) use ($attentionItems): void {
                    $attentionItems->push([
                        'rank' => 2,
                        'badge' => 'pending',
                        'badge_type' => 'status',
                        'title' => $request->title,
                        'context' => implode(' · ', array_filter([
                            $request->asset?->name,
                            $request->location?->name,
                        ])),
                        'date' => 'Diajukan '.$request->created_at?->locale('id')->translatedFormat('d M Y'),
                        'action' => 'Lihat',
                        'url' => route('maintenance-requests.show', $request),
                    ]);
                });
        }

        $schedules = collect();
        if ($isManager || $isTechnician) {
            $scheduleScope = MaintenanceSchedule::query()
                ->with(['asset.location', 'assignedTechnician'])
                ->where('status', 'active');

            if ($isTechnician) {
                $scheduleScope->where('assigned_technician_id', $technicianId ?? 0);
            }

            (clone $scheduleScope)
                ->whereDate('next_due_date', '<', today())
                ->orderBy('next_due_date')
                ->limit(5)
                ->get()
                ->each(function (MaintenanceSchedule $schedule) use ($attentionItems, $isManager): void {
                    $attentionItems->push([
                        'rank' => 0,
                        'badge' => 'overdue',
                        'badge_type' => 'status',
                        'title' => $schedule->title,
                        'context' => implode(' · ', array_filter([
                            $schedule->asset?->name,
                            $schedule->asset?->location?->name,
                        ])),
                        'date' => 'Jatuh tempo '.$schedule->next_due_date?->locale('id')->translatedFormat('d M Y'),
                        'action' => $isManager ? 'Buka aset' : 'Lihat Work Order',
                        'url' => $isManager
                            ? route('assets.show', $schedule->asset_id)
                            : route('work-orders.index'),
                    ]);
                });

            $schedules = (clone $scheduleScope)
                ->whereDate('next_due_date', '>=', today())
                ->whereDate('next_due_date', '<=', today()->addDays(30))
                ->orderBy('next_due_date')
                ->limit(5)
                ->get();
        }

        $attentionItems = $attentionItems
            ->sortBy('rank')
            ->take(5)
            ->values();

        $chartDates = collect(range(29, 0))
            ->map(fn (int $daysAgo) => now()->subDays($daysAgo)->startOfDay());
        $dailyRequests = (clone $requests)
            ->selectRaw('DATE(created_at) as request_date, COUNT(*) as total')
            ->where('created_at', '>=', $chartDates->first())
            ->groupBy('request_date')
            ->pluck('total', 'request_date');
        $chartValues = $chartDates
            ->map(fn ($date) => (int) $dailyRequests->get($date->toDateString(), 0))
            ->values();
        $conditionCounts = Asset::query()
            ->select('condition')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('condition')
            ->pluck('total', 'condition');
        $conditionLabels = ['good' => 'Baik', 'fair' => 'Cukup', 'poor' => 'Buruk', 'damaged' => 'Rusak'];
        $conditionValues = collect($conditionLabels)->map(
            fn (string $label, string $key) => (int) $conditionCounts->get($key, 0)
        );

        $lowStockParts = $isManager
            ? SparePart::query()
                ->where('is_active', true)
                ->whereColumn('stock_quantity', '<=', 'minimum_stock')
                ->orderBy('stock_quantity')
                ->limit(5)
                ->get()
            : collect();

        $technicianWorkload = $isManager
            ? Technician::query()
                ->where('employment_status', 'active')
                ->withCount(['workOrders as active_work_orders_count' => fn (Builder $query) => $query->whereIn('status', ['open', 'assigned', 'in_progress'])])
                ->orderByDesc('active_work_orders_count')
                ->orderBy('name')
                ->limit(5)
                ->get()
            : collect();

        if ($isTechnician) {
            $assignedCount = (clone $workOrders)->where('status', 'assigned')->count();
            $inProgressCount = (clone $workOrders)->where('status', 'in_progress')->count();
            $stats = [
                [
                    'label' => 'Work Order aktif',
                    'value' => $activeCount,
                    'icon' => 'wrench',
                    'hint' => 'Ditugaskan kepada Anda',
                    'url' => route('work-orders.index'),
                    'action' => 'Lihat',
                ],
                [
                    'label' => 'Menunggu dikerjakan',
                    'value' => $assignedCount,
                    'icon' => 'clipboard-clock',
                    'hint' => 'Siap mulai dikerjakan',
                ],
                [
                    'label' => 'Sedang dikerjakan',
                    'value' => $inProgressCount,
                    'icon' => 'clipboard-list',
                    'hint' => 'Dalam proses perbaikan',
                ],
                [
                    'label' => 'Selesai bulan ini',
                    'value' => $completedCount,
                    'icon' => 'circle-check',
                    'hint' => now()->locale('id')->translatedFormat('F Y'),
                ],
            ];
        } elseif ($isEmployee) {
            $employeeRequestCount = (clone $requests)->count();
            $activeRequestCount = (clone $requests)->whereIn('status', ['approved', 'in_progress'])->count();
            $completedRequestCount = (clone $requests)->where('status', 'completed')->count();
            $requestStatusCounts = (clone $requests)
                ->select('status')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');
            $requestStatusLabels = [
                'pending' => 'Menunggu ditinjau',
                'approved' => 'Disetujui',
                'in_progress' => 'Sedang ditangani',
                'completed' => 'Selesai',
                'rejected' => 'Ditolak',
            ];
            $requestStatusSummary = collect($requestStatusLabels)
                ->map(fn (string $label, string $status): array => [
                    'status' => $status,
                    'label' => $label,
                    'value' => (int) $requestStatusCounts->get($status, 0),
                ])
                ->values();
            $stats = [
                [
                    'label' => 'Total permintaan',
                    'value' => $employeeRequestCount,
                    'icon' => 'clipboard-list',
                    'hint' => 'Laporan yang Anda kirim',
                    'url' => route('maintenance-requests.index'),
                    'action' => 'Lihat',
                ],
                [
                    'label' => 'Menunggu ditinjau',
                    'value' => $pendingCount,
                    'icon' => 'clipboard-clock',
                    'hint' => 'Menanti respons pengelola',
                    'url' => route('maintenance-requests.index'),
                ],
                [
                    'label' => 'Sedang ditangani',
                    'value' => $activeRequestCount,
                    'icon' => 'wrench',
                    'hint' => 'Disetujui atau dalam perbaikan',
                    'url' => route('maintenance-requests.index'),
                ],
                [
                    'label' => 'Selesai',
                    'value' => $completedRequestCount,
                    'icon' => 'circle-check',
                    'hint' => 'Permintaan yang telah ditangani',
                    'url' => route('maintenance-requests.index'),
                ],
            ];
        } else {
            $stats = [
                [
                    'label' => 'Permintaan menunggu',
                    'value' => $pendingCount,
                    'icon' => 'clipboard-clock',
                    'hint' => $pendingCount > 0 ? 'Perlu ditinjau' : 'Tidak ada yang menunggu',
                    'variant' => 'attention',
                    'url' => route('maintenance-requests.index'),
                    'action' => 'Tinjau',
                ],
                [
                    'label' => 'Work Order aktif',
                    'value' => $activeCount,
                    'icon' => 'wrench',
                    'hint' => 'Terbuka, ditugaskan, atau diproses',
                    'variant' => 'standard',
                    'url' => $isManager || $isTechnician
                        ? route('work-orders.index')
                        : route('maintenance-requests.index'),
                ],
                [
                    'label' => 'Selesai bulan ini',
                    'value' => $completedCount,
                    'icon' => 'circle-check',
                    'hint' => now()->locale('id')->translatedFormat('F Y'),
                    'variant' => 'standard',
                ],
                [
                    'label' => 'Total aset',
                    'value' => Asset::count(),
                    'icon' => 'package',
                    'hint' => 'Aset terdaftar',
                    'variant' => 'quiet',
                    'url' => $isManager ? route('assets.index') : null,
                ],
            ];
        }

        return view('dashboard.index', [
            'role' => $role,
            'isManager' => $isManager,
            'isTechnician' => $isTechnician,
            'isEmployee' => $isEmployee,
            'stats' => $stats,
            'attentionItems' => $attentionItems,
            'employeeRequestCount' => $employeeRequestCount ?? 0,
            'requestStatusSummary' => $requestStatusSummary ?? collect(),
            'maintenanceChart' => [
                'labels' => $chartDates->map(fn ($date) => $date->locale('id')->translatedFormat('d M'))->all(),
                'values' => $chartValues->all(),
                'total' => $chartValues->sum(),
            ],
            'conditionChart' => [
                'labels' => collect($conditionLabels)
                    ->map(fn (string $label, string $key) => $label.' · '.(int) $conditionCounts->get($key, 0))
                    ->values()
                    ->all(),
                'values' => $conditionValues->values()->all(),
                'total' => $conditionValues->sum(),
            ],
            'recentRequests' => (clone $requests)->latest()->limit(6)->get(),
            'recentWorkOrders' => $isTechnician
                ? (clone $workOrders)->latest()->limit(8)->get()
                : collect(),
            'schedules' => $schedules,
            'lowStockParts' => $lowStockParts,
            'technicianWorkload' => $technicianWorkload,
        ]);
    }
}
