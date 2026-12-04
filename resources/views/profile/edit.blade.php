@extends('layouts.app')
@section('title', 'Profil')
@section('content')
    <div class="mb-6"><p class="text-sm text-slate-500">Pengaturan akun</p><h2 class="mt-1 text-2xl font-bold">Profil</h2><p class="mt-1 text-sm text-slate-500">Kelola informasi akun dan keamanan.</p></div>
    <div class="grid gap-5 xl:grid-cols-2">
        <section class="surface-panel p-5 sm:p-7">@include('profile.partials.update-profile-information-form', ['user' => $user])</section>
        <section class="surface-panel p-5 sm:p-7">@include('profile.partials.update-password-form')</section>
        <section class="surface-panel border-danger/40 p-5 sm:p-7 xl:col-span-2">@include('profile.partials.delete-user-form')</section>
    </div>
@endsection
