@extends('layouts.app')
@section('title', 'Edit Suku Cadang')
@section('content')
    <div class="mb-6"><a href="{{ route('spare-parts.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Suku cadang</a><h2 class="mt-3 text-2xl font-bold">Edit suku cadang</h2><p class="mt-1 text-sm text-slate-500">{{ $sparePart->part_code }} · {{ $sparePart->name }}</p></div>
    <form method="POST" action="{{ route('spare-parts.update', $sparePart) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@csrf @method('PUT') @include('spare-parts._form')</form>
@endsection
