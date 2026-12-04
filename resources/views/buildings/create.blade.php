@extends('layouts.app')
@section('title', 'Tambah Gedung')
@section('content')
    <div class="mb-6"><a href="{{ route('buildings.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Gedung</a><h2 class="mt-3 text-2xl font-bold">Tambah gedung</h2><p class="mt-1 text-sm text-slate-500">Daftarkan gedung untuk mengelompokkan lokasi.</p></div>
    <form method="POST" action="{{ route('buildings.store') }}" class="surface-panel p-5 sm:p-7">
        @include('buildings._form', ['building' => new \App\Models\Building()])
    </form>
@endsection
