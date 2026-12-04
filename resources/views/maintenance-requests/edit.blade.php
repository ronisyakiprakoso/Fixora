@extends('layouts.app')
@section('title', 'Tinjau Permintaan')
@section('content')
    <div class="mb-6"><a href="{{ route('maintenance-requests.show', $maintenanceRequest) }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">← Detail permintaan</a><h2 class="mt-3 text-2xl font-bold">Tinjau permintaan</h2><p class="mt-1 text-sm text-slate-500">{{ $maintenanceRequest->request_code }} · {{ $maintenanceRequest->title }}</p></div>
    <form method="POST" action="{{ route('maintenance-requests.update', $maintenanceRequest) }}" class="surface-panel p-5 sm:p-7">@method('PUT') @include('maintenance-requests._form', ['isManager' => true])</form>
@endsection
