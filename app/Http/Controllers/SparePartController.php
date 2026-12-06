<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Models\SparePartTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SparePartController extends Controller
{
    public function index(): View
    {
        return view('spare-parts.index', [
            'spareParts' => SparePart::latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('spare-parts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['part_code'] = ($data['part_code'] ?? null) ?: $this->generateCode();

        DB::transaction(function () use ($data): void {
            $part = SparePart::create($data);

            if ($part->stock_quantity > 0) {
                $this->recordStockChange($part, 'opening', $part->stock_quantity, 'Opening stock');
            }
        });

        return redirect()->route('spare-parts.index')->with('success', 'Suku cadang berhasil ditambahkan.');
    }

    public function show(SparePart $sparePart): View
    {
        return view('spare-parts.show', [
            'sparePart' => $sparePart->load(['transactions.user', 'usages.workOrder']),
        ]);
    }

    public function edit(SparePart $sparePart): View
    {
        return view('spare-parts.edit', ['sparePart' => $sparePart]);
    }

    public function update(Request $request, SparePart $sparePart): RedirectResponse
    {
        $data = $request->validate($this->rules($sparePart));
        $previousStock = $sparePart->stock_quantity;
        $newStock = (int) $data['stock_quantity'];
        $reason = $data['stock_adjustment_reason'] ?? 'Manual stock adjustment';
        unset($data['stock_adjustment_reason']);

        DB::transaction(function () use ($sparePart, $data, $previousStock, $newStock, $reason): void {
            $sparePart->update($data);

            if ($previousStock !== $newStock) {
                $direction = $newStock > $previousStock ? 'adjustment_in' : 'adjustment_out';
                $this->recordStockChange($sparePart, $direction, abs($newStock - $previousStock), $reason);
            }
        });

        return redirect()->route('spare-parts.index')->with('success', 'Data suku cadang berhasil diperbarui.');
    }

    public function destroy(SparePart $sparePart): RedirectResponse
    {
        $sparePart->delete();

        return redirect()->route('spare-parts.index')->with('success', 'Suku cadang berhasil diarsipkan.');
    }

    private function rules(?SparePart $sparePart = null): array
    {
        return [
            'part_code' => ['nullable', 'string', 'max:255', Rule::unique('spare_parts')->ignore($sparePart?->id)],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'stock_adjustment_reason' => $sparePart
                ? ['nullable', 'string', 'max:255']
                : ['prohibited'],
        ];
    }

    private function recordStockChange(SparePart $part, string $type, int $quantity, string $reason): void
    {
        SparePartTransaction::create([
            'spare_part_id' => $part->id,
            'user_id' => Auth::id(),
            'transaction_type' => $type,
            'quantity' => $quantity,
            'unit_cost' => $part->unit_cost,
            'reference' => $part->part_code,
            'notes' => $reason,
            'occurred_at' => now(),
        ]);
    }

    private function generateCode(): string
    {
        do {
            $code = 'PART-'.Str::upper(Str::random(8));
        } while (SparePart::where('part_code', $code)->exists());

        return $code;
    }
}
