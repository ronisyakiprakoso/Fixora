@extends('layouts.app')
@section('title', 'Gedung')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-sm text-slate-500">Manajemen lokasi</p><h2 class="mt-1 text-2xl font-bold tracking-tight">Gedung</h2></div>
        <a href="{{ route('buildings.create') }}" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i> Tambah gedung</a>
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table><thead><tr><th>Kode</th><th>Nama gedung</th><th>Alamat</th><th>Lokasi</th><th>Status</th><th></th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse ($buildings as $building)
                <tr><td class="font-data font-semibold text-text">{{ $building->building_code }}</td><td>{{ $building->name }}</td><td class="max-w-sm truncate">{{ $building->address }}</td><td class="font-data text-right">{{ $building->locations_count }}</td><td><x-status-badge :status="$building->status" /></td><td><div class="flex justify-end gap-2"><a href="{{ route('buildings.show', $building) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Detail"><i data-lucide="eye" class="h-4 w-4"></i></a><a href="{{ route('buildings.edit', $building) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Edit"><i data-lucide="pencil" class="h-4 w-4"></i></a><form method="POST" action="{{ route('buildings.destroy', $building) }}" onsubmit="return confirm('Arsipkan gedung ini?')">@csrf @method('DELETE')<button class="rounded-lg p-2 text-danger hover:bg-danger-bg" aria-label="Arsipkan"><i data-lucide="archive" class="h-4 w-4"></i></button></form></div></td></tr>
            @empty
                <tr><td colspan="6" class="py-12 text-center text-slate-500">Belum ada data gedung.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $buildings->links() }}</div>
    </div>
@endsection
