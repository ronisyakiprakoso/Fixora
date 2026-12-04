@extends('layouts.app')

@section('title', 'Pengguna & Role')
@section('page-description', 'Administrasi akses akun')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-primary-ink">Administrasi akses</p>
            <h2 class="mt-1 font-heading text-2xl font-semibold tracking-tight text-text">Pengguna &amp; Role</h2>
            <p class="mt-2 max-w-2xl text-sm text-text-2">Tambahkan akun dan atur aksesnya. Role Administrator tidak dapat diberikan dari halaman ini.</p>
        </div>
        <span class="inline-flex items-center gap-2 self-start rounded-full bg-primary-soft px-3 py-1.5 text-xs font-semibold text-primary-ink sm:self-auto">
            <i data-lucide="users-round" class="h-4 w-4" aria-hidden="true"></i>
            {{ $users->total() }} akun
        </span>
    </div>

    <section class="surface-panel mb-6 rounded-xl p-5 sm:p-6" aria-labelledby="add-user-heading">
        <div class="mb-5">
            <h3 id="add-user-heading" class="font-heading text-lg font-semibold text-text">Tambah pengguna</h3>
            <p class="mt-1 text-sm text-text-2">Pilih role operasional dan tentukan kata sandi awal untuk akun baru.</p>
        </div>
        <form method="POST" action="{{ route('user-roles.store') }}">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="new_name">Nama lengkap</label>
                    <input id="new_name" name="name" value="{{ old('name') }}" required autocomplete="name" class="w-full">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <label for="new_email">Alamat email</label>
                    <input id="new_email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>
                <div>
                    <label for="new_role_id">Role</label>
                    <select id="new_role_id" name="role_id" required class="w-full">
                        <option value="" disabled @selected(old('role_id') === null)>Pilih role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role_id')" class="mt-1" />
                </div>
                <div>
                    <label for="new_password">Kata sandi awal</label>
                    <input id="new_password" name="password" type="password" required autocomplete="new-password" class="w-full">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>
                <div>
                    <label for="new_password_confirmation">Konfirmasi kata sandi</label>
                    <input id="new_password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full">
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary">Tambah pengguna</button>
            </div>
        </form>
    </section>

    <section class="surface-panel overflow-hidden rounded-xl" aria-label="Daftar akun dan role">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role saat ini</th>
                        <th>Ubah role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <span class="block font-medium text-text">{{ $user->name }}</span>
                                <span class="mt-1 block text-xs text-text-3">{{ $user->email }}</span>
                            </td>
                            <td>
                                <span class="inline-flex rounded-full bg-sunken px-2.5 py-1 text-xs font-semibold text-text-2">{{ $user->role?->name ?? 'Tidak memiliki role' }}</span>
                            </td>
                            <td>
                                @if ((int) $user->id === (int) auth()->id())
                                    <span class="text-xs text-text-3">Akun admin yang sedang digunakan</span>
                                @elseif ($user->role?->slug === 'admin')
                                    <span class="text-xs text-text-3">Role Administrator tidak dapat diubah dari halaman ini</span>
                                @else
                                    <form method="POST" action="{{ route('user-roles.update', $user) }}" class="flex min-w-64 items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <label class="sr-only" for="role-{{ $user->id }}">Role untuk {{ $user->name }}</label>
                                        <select id="role-{{ $user->id }}" name="role_id" class="min-w-0 flex-1">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-secondary min-h-10 px-3">Simpan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center">
                                <p class="text-sm font-medium text-text">Belum ada akun pengguna.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-border px-5 py-4">{{ $users->links() }}</div>
        @endif
    </section>
@endsection
