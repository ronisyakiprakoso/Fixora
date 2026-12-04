@extends('layouts.app')
@section('title', 'Teknisi')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm text-slate-500">Tim pemeliharaan</p><h2 class="mt-1 text-2xl font-bold tracking-tight">Teknisi</h2></div><a href="{{ route('technicians.create') }}" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i> Tambah teknisi</a></div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><div class="overflow-x-auto"><table><thead><tr><th>Kode</th><th>Nama teknisi</th><th>Keahlian</th><th>Akun</th><th>Status</th><th></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($technicians as $technician)
            <tr><td class="font-data font-semibold text-text">{{ $technician->employee_code ?: '—' }}</td><td>{{ $technician->name ?: $technician->user?->name }}</td><td>{{ $technician->expertise ?: $technician->specialization ?: '—' }}</td><td>{{ $technician->user?->email ?? 'Belum terhubung' }}</td><td><x-status-badge :status="$technician->employment_status" /></td><td><div class="flex justify-end gap-2"><a href="{{ route('technicians.show', $technician) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Detail"><i data-lucide="eye" class="h-4 w-4"></i></a><a href="{{ route('technicians.edit', $technician) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Edit"><i data-lucide="pencil" class="h-4 w-4"></i></a><form method="POST" action="{{ route('technicians.destroy', $technician) }}" onsubmit="return confirm('Arsipkan teknisi ini?')">@csrf @method('DELETE')<button class="rounded-lg p-2 text-danger hover:bg-danger-bg" aria-label="Arsipkan"><i data-lucide="archive" class="h-4 w-4"></i></button></form></div></td></tr>
        @empty
            <tr><td colspan="6" class="py-12 text-center"><p class="font-medium text-slate-700">Belum ada teknisi</p><p class="mt-1 text-sm text-slate-500">Tambahkan profil teknisi agar dapat ditugaskan ke work order.</p></td></tr>
        @endforelse
    </tbody></table></div><div class="border-t border-slate-100 px-5 py-4">{{ $technicians->links() }}</div></div>
@endsection
