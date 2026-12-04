@extends('layouts.app')
@section('title', 'Edit Aset')
@section('content')
    <div class="mb-6"><a href="{{ route('assets.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Aset</a><h2 class="mt-3 text-2xl font-bold">Edit aset</h2><p class="mt-1 text-sm text-slate-500">{{ $asset->asset_code }} · {{ $asset->name }}</p></div>
    <form method="POST" action="{{ route('assets.update', $asset) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@method('PUT') @include('assets._form')</form>
@endsection
