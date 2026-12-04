<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserRoleController extends Controller
{
    private const ROLE_SLUGS = ['admin', 'facility-manager', 'technician', 'employee'];

    public function index(): View
    {
        return view('user-roles.index', [
            'users' => User::with('role')->orderBy('name')->paginate(15),
            'roles' => Role::query()->whereIn('slug', self::ROLE_SLUGS)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $roleIds = Role::query()->whereIn('slug', self::ROLE_SLUGS)->pluck('id')->all();
        $data = $request->validate([
            'role_id' => ['required', 'integer', Rule::in($roleIds)],
        ]);

        if ((int) $user->id === (int) $request->user()->id
            && (int) $data['role_id'] !== (int) $user->role_id) {
            throw ValidationException::withMessages([
                'role_id' => 'Role akun yang sedang digunakan tidak dapat diubah dari halaman ini.',
            ]);
        }

        $user->update(['role_id' => (int) $data['role_id']]);

        return redirect()->route('user-roles.index')->with('success', 'Role pengguna berhasil diperbarui.');
    }
}
