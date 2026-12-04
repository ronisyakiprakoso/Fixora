@extends('layouts.app')
@section('title', 'Work Order')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm text-slate-500">Penugasan dan pelaksanaan</p><h2 class="mt-1 text-2xl font-bold tracking-tight">Work order</h2></div>@if ($canManage)<a href="{{ route('work-orders.create') }}" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i> Buat work order</a>@endif</div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><div class="overflow-x-auto"><table><thead><tr><th>Kode</th><th>Pekerjaan</th><th>Permintaan / aset</th><th>Teknisi</th><th>Jadwal</th><th>Status</th><th></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($workOrders as $workOrder)
            <tr><td class="font-data font-semibold text-text">{{ $workOrder->work_order_code }}</td><td><span class="font-medium">{{ $workOrder->title }}</span><span class="mt-1 block font-data text-xs text-text-3">{{ $workOrder->created_at?->format('d M Y') }}</span></td><td><span class="font-data text-xs">{{ $workOrder->maintenanceRequest?->request_code }}</span><span class="mt-1 block text-xs text-text-3">{{ $workOrder->maintenanceRequest?->asset?->name ?? '—' }}</span></td><td>{{ $workOrder->technician?->name ?: $workOrder->technician?->user?->name ?: 'Belum ditugaskan' }}</td><td class="font-data text-xs">{{ $workOrder->scheduled_start_at?->format('d M Y H:i') ?? 'Belum dijadwalkan' }}</td><td><x-status-badge :status="$workOrder->status" /></td><td class="text-right"><div class="flex justify-end gap-2"><a href="{{ route('work-orders.show', $workOrder) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Detail"><i data-lucide="eye" class="h-4 w-4"></i></a><a href="{{ route('work-orders.edit', $workOrder) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Edit"><i data-lucide="pencil" class="h-4 w-4"></i></a></div></td></tr>
        @empty
            <tr><td colspan="7" class="py-12 text-center"><p class="font-medium text-slate-700">Belum ada work order</p><p class="mt-1 text-sm text-slate-500">Work order dibuat dari permintaan perbaikan yang sudah masuk.</p></td></tr>
        @endforelse
    </tbody></table></div><div class="border-t border-slate-100 px-5 py-4">{{ $workOrders->links() }}</div></div>
@endsection
