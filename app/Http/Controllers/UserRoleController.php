<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserRoleController extends Controller
{
    private const ASSIGNABLE_ROLE_SLUGS = ['facility-manager', 'technician', 'employee'];

    public function index(): View
    {
        return view('user-roles.index', [
            'users' => User::with('role')->orderBy('name')->paginate(15),
            'roles' => Role::query()->whereIn('slug', self::ASSIGNABLE_ROLE_SLUGS)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $roleIds = $this->assignableRoleIds();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role_id' => ['required', 'integer', Rule::in($roleIds)],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'role_id' => (int) $data['role_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('user-roles.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $roleIds = $this->assignableRoleIds();
        $data = $request->validate([
            'role_id' => ['required', 'integer', Rule::in($roleIds)],
        ]);

        if ((int) $user->id === (int) $request->user()->id
            && (int) $data['role_id'] !== (int) $user->role_id) {
            throw ValidationException::withMessages([
                'role_id' => 'Role akun yang sedang digunakan tidak dapat diubah dari halaman ini.',
            ]);
        }

        $targetRole = Role::query()->findOrFail((int) $data['role_id']);

        if (
            $user->role?->slug === 'technician'
            && $targetRole->slug !== 'technician'
            && $user->technician()->withTrashed()
                ->whereHas('workOrders', fn ($query) => $query->whereIn('status', ['open', 'assigned', 'in_progress']))
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'role_id' => 'Role Technician tidak dapat diubah selama masih ada work order aktif yang ditugaskan.',
            ]);
        }

        $user->update(['role_id' => $targetRole->id]);

        return redirect()->route('user-roles.index')->with('success', 'Role pengguna berhasil diperbarui.');
    }

    /**
     * @return list<int>
     */
    private function assignableRoleIds(): array
    {
        return Role::query()
            ->whereIn('slug', self::ASSIGNABLE_ROLE_SLUGS)
            ->pluck('id')
            ->all();
    }
}
