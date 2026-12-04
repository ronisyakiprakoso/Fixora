@extends('layouts.app')
@section('title', 'Tambah Aset')
@section('content')
    <div class="mb-6"><a href="{{ route('assets.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Aset</a><h2 class="mt-3 text-2xl font-bold">Tambah aset</h2><p class="mt-1 text-sm text-slate-500">Catat detail dan lokasi aset baru.</p></div>
    <form method="POST" action="{{ route('assets.store') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@include('assets._form')</form>
@endsection
