@extends('layouts.app')
@section('title', 'Detail Lokasi')
@section('content')
    <div class="mb-6 flex items-end justify-between"><div><a href="{{ route('locations.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Lokasi</a><h2 class="mt-3 text-2xl font-bold">{{ $location->name }}</h2><p class="mt-1 text-sm text-slate-500">{{ $location->location_code }} · {{ $location->building?->name }}</p></div><a href="{{ route('locations.edit', $location) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Edit</a></div>
    <section class="rounded-2xl border border-slate-200 bg-white p-5"><h3 class="font-semibold">Aset di lokasi ini</h3><div class="mt-4 divide-y divide-slate-100">@forelse ($location->assets as $asset)<a href="{{ route('assets.show', $asset) }}" class="flex flex-wrap justify-between gap-2 py-3 text-sm hover:text-slate-950"><span class="font-medium">{{ $asset->name }}</span><span class="text-slate-500">{{ $asset->asset_code }} · {{ $asset->condition }}</span></a>@empty<p class="py-4 text-sm text-slate-500">Belum ada aset di lokasi ini.</p>@endforelse</div></section>
@endsection
