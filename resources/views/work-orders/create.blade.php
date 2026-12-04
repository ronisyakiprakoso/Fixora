@extends('layouts.app')
@section('title', 'Buat Work Order')
@section('content')
    <div class="mb-6"><a href="{{ route('work-orders.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Work order</a><h2 class="mt-3 text-2xl font-bold">Buat work order</h2><p class="mt-1 text-sm text-slate-500">Tugaskan permintaan perbaikan kepada teknisi.</p></div>
    @if ($requests->isEmpty())<div class="rounded-2xl border border-slate-200 bg-white p-8 text-center"><p class="font-medium text-slate-800">Tidak ada permintaan yang siap ditugaskan.</p><a href="{{ route('maintenance-requests.index') }}" class="mt-3 inline-block text-sm font-semibold underline">Lihat permintaan perbaikan</a></div>@else<form method="POST" action="{{ route('work-orders.store') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@include('work-orders._form')</form>@endif
@endsection
