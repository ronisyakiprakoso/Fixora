@extends('layouts.app')
@section('title', 'Aset')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm text-slate-500">Inventaris fasilitas</p><h2 class="mt-1 text-2xl font-bold tracking-tight">Aset</h2></div><a href="{{ route('assets.create') }}" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i> Tambah aset</a></div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><div class="overflow-x-auto"><table><thead><tr><th>Kode aset</th><th>Aset</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th>Status</th><th></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($assets as $asset)
            <tr><td class="font-data font-semibold text-text">{{ $asset->asset_code }}</td><td><span class="font-medium">{{ $asset->name }}</span><span class="mt-1 block text-xs text-text-3">{{ $asset->brand }} {{ $asset->model }}</span></td><td>{{ $asset->category?->name ?? '—' }}</td><td><span>{{ $asset->location?->name ?? '—' }}</span><span class="mt-1 block text-xs text-text-3">{{ $asset->location?->building?->name }}</span></td><td><x-status-badge :status="$asset->condition" type="condition" /></td><td><x-status-badge :status="$asset->status" /></td><td><div class="flex justify-end gap-2"><a href="{{ route('assets.show', $asset) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Detail"><i data-lucide="eye" class="h-4 w-4"></i></a><a href="{{ route('assets.edit', $asset) }}" class="rounded-lg p-2 text-text-2 hover:bg-sunken" aria-label="Edit"><i data-lucide="pencil" class="h-4 w-4"></i></a><form method="POST" action="{{ route('assets.destroy', $asset) }}" onsubmit="return confirm('Arsipkan aset ini?')">@csrf @method('DELETE')<button class="rounded-lg p-2 text-danger hover:bg-danger-bg" aria-label="Arsipkan"><i data-lucide="archive" class="h-4 w-4"></i></button></form></div></td></tr>
        @empty
            <tr><td colspan="7" class="py-12 text-center"><p class="font-medium text-slate-700">Belum ada aset</p><p class="mt-1 text-sm text-slate-500">Tambahkan aset pertama untuk memulai inventaris.</p></td></tr>
        @endforelse
    </tbody></table></div><div class="border-t border-slate-100 px-5 py-4">{{ $assets->links() }}</div></div>
@endsection
