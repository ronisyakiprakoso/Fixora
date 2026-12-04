@extends('layouts.app')
@section('title', 'Detail Aset')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><a href="{{ route('assets.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Aset</a><h2 class="mt-3 text-2xl font-bold">{{ $asset->name }}</h2><p class="mt-1 text-sm text-slate-500">{{ $asset->asset_code }} · {{ $asset->category?->name }}</p></div><a href="{{ route('assets.edit', $asset) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Edit aset</a></div>
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach (['Lokasi' => ($asset->location?->building?->name ?? '—').' · '.($asset->location?->name ?? '—'), 'Merek / model' => trim(($asset->brand ?? '').' '.($asset->model ?? '')) ?: '—', 'Nomor seri' => $asset->serial_number ?: '—', 'Kondisi' => ucfirst($asset->condition), 'Status' => ucfirst($asset->status), 'Tanggal pembelian' => $asset->purchase_date?->format('d M Y') ?? '—', 'Harga' => $asset->purchase_price ? 'Rp '.number_format((float) $asset->purchase_price, 0, ',', '.') : '—', 'Garansi' => $asset->warranty_expires_at?->format('d M Y') ?? '—'] as $label => $value)
            <article class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p><p class="mt-2 font-semibold text-slate-900">{{ $value }}</p></article>
        @endforeach
        <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:col-span-2 xl:col-span-3"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</p><p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $asset->description ?: 'Tidak ada deskripsi.' }}</p></article>
    </section>
@endsection
