@extends('layouts.app')
@section('title', 'Edit Teknisi')
@section('content')
    <div class="mb-6"><a href="{{ route('technicians.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Teknisi</a><h2 class="mt-3 text-2xl font-bold">Edit teknisi</h2><p class="mt-1 text-sm text-slate-500">{{ $technician->name }}</p></div>
    <form method="POST" action="{{ route('technicians.update', $technician) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@method('PUT') @include('technicians._form')</form>
@endsection
