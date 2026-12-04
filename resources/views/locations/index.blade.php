@extends('layouts.app')
@section('title', 'Lokasi')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm text-slate-500">Manajemen fasilitas</p><h2 class="mt-1 text-2xl font-bold tracking-tight">Lokasi</h2></div><a href="{{ route('locations.create') }}" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i> Tambah lokasi</a></div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><div class="overflow-x-auto"><table><thead><tr><th>Kode lokasi</th><th>Nama</th><th>Gedung</th><th>Lantai</th><th>Aset</th><th></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($locations as $location)
            <tr><td class="font-data font-semibold text-text">{{ $location->location_code }}</td><td>{{ $location->name }}</td><td>{{ $location->building?->name ?? '—' }}</td><td>{{ $location->floor ?: '—' }}</td><td class="font-data text-right">{{ $location->assets_count }}</td><td><div class="flex justify-end gap-2"><a href="{{ route('locations.show', $location) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Detail"><i data-lucide="eye" class="h-4 w-4"></i></a><a href="{{ route('locations.edit', $location) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Ubah"><i data-lucide="pencil" class="h-4 w-4"></i></a><form method="POST" action="{{ route('locations.destroy', $location) }}" onsubmit="return confirm('Arsipkan lokasi ini?')">@csrf @method('DELETE')<button class="rounded-lg p-2 text-danger hover:bg-danger-bg" aria-label="Arsipkan"><i data-lucide="archive" class="h-4 w-4"></i></button></form></div></td></tr>
        @empty
            <tr><td colspan="6" class="py-12 text-center"><p class="font-medium text-slate-700">Belum ada lokasi</p><p class="mt-1 text-sm text-slate-500">Buat gedung terlebih dahulu, lalu tambahkan lokasi.</p></td></tr>
        @endforelse
    </tbody></table></div><div class="border-t border-slate-100 px-5 py-4">{{ $locations->links() }}</div></div>
@endsection
