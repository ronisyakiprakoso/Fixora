@extends('layouts.app')
@section('title', 'Buat Permintaan')
@section('content')
    <div class="mb-6"><a href="{{ route('maintenance-requests.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Permintaan perbaikan</a><h2 class="mt-3 text-2xl font-bold">Buat permintaan perbaikan</h2><p class="mt-1 text-sm text-slate-500">Jelaskan masalah agar tim fasilitas dapat menanganinya.</p></div>
    <form method="POST" action="{{ route('maintenance-requests.store') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@include('maintenance-requests._form')</form>
@endsection
