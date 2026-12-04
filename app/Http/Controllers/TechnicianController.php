<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    public function index(): View
    {
        return view('technicians.index', [
            'technicians' => Technician::with('user')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('technicians.create', $this->formOptions() + ['technician' => new Technician()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $this->validateTechnicianUser($data['user_id'] ?? null);
        $data['employee_code'] = ($data['employee_code'] ?? null) ?: $this->generateCode();
        $data['specialization'] = $data['expertise'] ?? null;

        Technician::create($data);

        return redirect()->route('technicians.index')->with('success', 'Teknisi berhasil ditambahkan.');
    }

    public function show(Technician $technician): View
    {
        return view('technicians.show', [
            'technician' => $technician->load(['user', 'workOrders.maintenanceRequest']),
        ]);
    }

    public function edit(Technician $technician): View
    {
        return view('technicians.edit', $this->formOptions() + ['technician' => $technician]);
    }

    public function update(Request $request, Technician $technician): RedirectResponse
    {
        $data = $request->validate($this->rules($technician));
        $this->validateTechnicianUser($data['user_id'] ?? null);
        $data['employee_code'] = $data['employee_code'] ?: $technician->employee_code ?: $this->generateCode();
        $data['specialization'] = $data['expertise'] ?? null;
        $technician->update($data);

        return redirect()->route('technicians.index')->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function destroy(Technician $technician): RedirectResponse
    {
        if ($technician->workOrders()->whereIn('status', ['open', 'assigned', 'in_progress'])->exists()) {
            throw ValidationException::withMessages([
                'technician' => 'Teknisi masih memiliki work order aktif. Selesaikan atau alihkan tugas sebelum mengarsipkan.',
            ]);
        }

        $technician->delete();

        return redirect()->route('technicians.index')->with('success', 'Teknisi berhasil diarsipkan.');
    }

    private function rules(?Technician $technician = null): array
    {
        return [
            'employee_code' => ['nullable', 'string', 'max:255', Rule::unique('technicians')->ignore($technician?->id)],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id'), Rule::unique('technicians', 'user_id')->ignore($technician?->id)],
            'name' => ['required', 'string', 'max:255'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['required', Rule::in(['active', 'inactive', 'on_leave'])],
            'notes' => ['nullable', 'string'],
        ];
    }

    private function formOptions(): array
    {
        return [
            'users' => User::whereHas('role', fn ($query) => $query->where('slug', 'technician'))
                ->orderBy('name')
                ->get(),
        ];
    }

    private function validateTechnicianUser(?int $userId): void
    {
        if (
            $userId
            && ! User::whereKey($userId)
                ->whereHas('role', fn ($query) => $query->where('slug', 'technician'))
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'user_id' => 'Akun yang dipilih harus memiliki role Technician.',
            ]);
        }
    }

    private function generateCode(): string
    {
        do {
            $code = 'TECH-'.Str::upper(Str::random(8));
        } while (Technician::where('employee_code', $code)->exists());

        return $code;
    }
}
