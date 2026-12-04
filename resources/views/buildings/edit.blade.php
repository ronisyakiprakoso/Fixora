@extends('layouts.app')
@section('title', 'Edit Gedung')
@section('content')
    <div class="mb-6"><a href="{{ route('buildings.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Gedung</a><h2 class="mt-3 text-2xl font-bold">Edit gedung</h2><p class="mt-1 text-sm text-slate-500">{{ $building->name }}</p></div>
    <form method="POST" action="{{ route('buildings.update', $building) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@method('PUT') @include('buildings._form')</form>
@endsection
