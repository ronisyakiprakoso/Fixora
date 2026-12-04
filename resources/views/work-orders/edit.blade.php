@extends('layouts.app')
@section('title', 'Perbarui Work Order')
@section('content')
    <div class="mb-6"><a href="{{ route('work-orders.show', $workOrder) }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Detail work order</a><h2 class="mt-3 text-2xl font-bold">Perbarui work order</h2><p class="mt-1 text-sm text-slate-500">{{ $workOrder->work_order_code }} · {{ $workOrder->title }}</p></div>
    <form method="POST" action="{{ route('work-orders.update', $workOrder) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@method('PUT') @include('work-orders._form')</form>
@endsection
