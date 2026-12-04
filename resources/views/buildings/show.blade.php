@extends('layouts.app')
@section('title', 'Detail Gedung')
@section('content')
    <div class="mb-6 flex items-end justify-between"><div><a href="{{ route('buildings.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Gedung</a><h2 class="mt-3 text-2xl font-bold">{{ $building->name }}</h2><p class="mt-1 text-sm text-slate-500">{{ $building->building_code }} · {{ $building->address }}</p></div><a href="{{ route('buildings.edit', $building) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Edit</a></div>
    <section class="rounded-2xl border border-slate-200 bg-white p-6"><h3 class="font-semibold">Lokasi di gedung ini</h3><div class="mt-4 divide-y divide-slate-100">@forelse ($building->locations as $location)<a href="{{ route('locations.show', $location) }}" class="flex justify-between py-3 text-sm hover:text-slate-950"><span>{{ $location->name }}</span><span class="text-slate-500">{{ $location->location_code }}</span></a>@empty<p class="py-4 text-sm text-slate-500">Belum ada lokasi terdaftar.</p>@endforelse</div></section>
@endsection
