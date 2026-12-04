@props(['status', 'type' => 'status'])

@php
    $key = strtolower((string) $status);
    $labels = [
        'pending' => 'Menunggu',
        'open' => 'Terbuka',
        'assigned' => 'Ditugaskan',
        'approved' => 'Disetujui',
        'in_progress' => 'Diproses',
        'completed' => 'Selesai',
        'verified' => 'Diverifikasi',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'maintenance' => 'Pemeliharaan',
        'on_leave' => 'Cuti',
        'good' => 'Baik',
        'fair' => 'Cukup',
        'poor' => 'Buruk',
        'damaged' => 'Rusak',
        'urgent' => 'Darurat',
        'high' => 'Tinggi',
        'medium' => 'Sedang',
        'low' => 'Rendah',
        'overdue' => 'Terlambat',
    ];
    $tone = match ($type) {
        'priority' => match ($key) {
            'urgent' => 'danger',
            'high' => 'warning',
            'medium' => 'info',
            default => 'neutral',
        },
        'condition' => match ($key) {
            'good' => 'success',
            'fair' => 'warning',
            'poor' => 'danger',
            default => 'neutral',
        },
        default => match ($key) {
            'completed', 'verified', 'active', 'good' => 'success',
            'pending', 'maintenance', 'fair', 'on_leave' => 'warning',
            'assigned', 'approved', 'in_progress', 'medium' => 'info',
            'urgent', 'high', 'rejected', 'cancelled', 'overdue', 'poor' => 'danger',
            default => 'neutral',
        },
    };
    $toneClasses = [
        'success' => 'bg-success-bg text-success',
        'warning' => 'bg-warning-bg text-warning',
        'danger' => 'bg-danger-bg text-danger',
        'info' => 'bg-info-bg text-info',
        'neutral' => 'bg-neutral-status-bg text-neutral-status',
    ];
    $label = $labels[$key] ?? ucfirst(str_replace('_', ' ', $key));
@endphp

<span {{ $attributes->merge(['class' => 'status-badge '.$toneClasses[$tone]]) }} aria-label="{{ $label }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $label }}
</span>
