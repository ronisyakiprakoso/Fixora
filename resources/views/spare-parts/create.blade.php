@extends('layouts.app')
@section('title', 'Tambah Suku Cadang')
@section('content')
    <div class="mb-6"><a href="{{ route('spare-parts.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Suku cadang</a><h2 class="mt-3 text-2xl font-bold">Tambah suku cadang</h2><p class="mt-1 text-sm text-slate-500">Jumlah stok awal akan dicatat pada riwayat transaksi.</p></div>
    <form method="POST" action="{{ route('spare-parts.store') }}" class="surface-panel p-5 sm:p-7">
        @include('spare-parts._form', ['sparePart' => new \App\Models\SparePart()])
    </form>
@endsection
