@extends('layouts.app')
@section('title', 'Tambah Lokasi')
@section('content')
    <div class="mb-6"><a href="{{ route('locations.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Lokasi</a><h2 class="mt-3 text-2xl font-bold">Tambah lokasi</h2><p class="mt-1 text-sm text-slate-500">Tentukan gedung dan detail lokasi fasilitas.</p></div>
    <form method="POST" action="{{ route('locations.store') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@include('locations._form')</form>
@endsection
