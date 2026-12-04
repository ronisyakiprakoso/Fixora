@csrf
<div class="grid gap-5 md:grid-cols-2">
    @if (isset($requests))
        <div class="md:col-span-2"><label for="maintenance_request_id">Permintaan perbaikan</label><select id="maintenance_request_id" name="maintenance_request_id" required class="w-full"><option value="">Pilih permintaan</option>@foreach ($requests as $requestItem)<option value="{{ $requestItem->id }}" @selected((string) old('maintenance_request_id', $selectedRequestId ?? '') === (string) $requestItem->id)>{{ $requestItem->request_code }} · {{ $requestItem->title }} · {{ $requestItem->location?->name }}</option>@endforeach</select><x-input-error :messages="$errors->get('maintenance_request_id')" class="mt-1" /></div>
    @endif
    @if ($canManage)
        <div><label for="technician_id">Teknisi</label><select id="technician_id" name="technician_id" class="w-full"><option value="">Belum ditugaskan</option>@foreach ($technicians as $technician)<option value="{{ $technician->id }}" @selected((string) old('technician_id', $workOrder->technician_id ?? '') === (string) $technician->id)>{{ $technician->name ?: $technician->user?->name }} · {{ $technician->expertise ?: 'Umum' }}@if ($technician->trashed() || $technician->employment_status !== 'active') (tidak aktif)@endif</option>@endforeach</select></div>
        <div><label for="scheduled_start_at">Jadwal mulai</label><input id="scheduled_start_at" type="datetime-local" name="scheduled_start_at" value="{{ old('scheduled_start_at', isset($workOrder?->scheduled_start_at) ? $workOrder->scheduled_start_at->format('Y-m-d\TH:i') : '') }}" class="w-full"></div>
        <div><label for="estimated_cost">Estimasi biaya</label><input id="estimated_cost" type="number" step="0.01" min="0" name="estimated_cost" value="{{ old('estimated_cost', $workOrder->estimated_cost ?? '') }}" class="w-full"></div>
    @endif
    @if (isset($workOrder))
        <div>
            <label for="status">Status</label>
            <select id="status" name="status" class="w-full">@foreach ($statusOptions as $value => $label)<option value="{{ $value }}" @selected(old('status', $workOrder->status) === $value)>{{ $label }}</option>@endforeach</select>
            <p class="mt-1 text-xs text-text-3">
                @if ($canManage)
                    Teknisi memperbarui progres dan menandai pekerjaan selesai. Manager dapat memverifikasi hasilnya.
                @else
                    Perbarui progres pekerjaan Anda. Manager akan memverifikasi setelah Anda menandai selesai.
                @endif
            </p>
        </div>
        <div><label for="actual_cost">Biaya aktual</label><input id="actual_cost" type="number" step="0.01" min="0" name="actual_cost" value="{{ old('actual_cost', $workOrder->actual_cost ?? '') }}" class="w-full"></div>
        <div class="md:col-span-2"><label for="completion_notes">Catatan penyelesaian</label><textarea id="completion_notes" name="completion_notes" rows="3" class="w-full">{{ old('completion_notes', $workOrder->completion_notes ?? '') }}</textarea></div>
        @if ($canManage && (array_key_exists('cancelled', $statusOptions) || $workOrder->status === 'cancelled'))
            <div class="md:col-span-2"><label for="cancellation_reason">Alasan pembatalan <span class="font-normal text-slate-400">(wajib jika dibatalkan)</span></label><textarea id="cancellation_reason" name="cancellation_reason" rows="3" class="w-full">{{ old('cancellation_reason', $workOrder->maintenanceRequest?->rejection_reason) }}</textarea><x-input-error :messages="$errors->get('cancellation_reason')" class="mt-1" /></div>
        @endif
    @else
        <div><label for="status">Status awal</label><select id="status" name="status" class="w-full"><option value="open" @selected(old('status', 'open') === 'open')>Terbuka</option><option value="assigned" @selected(old('status') === 'assigned')>Ditugaskan</option></select></div>
    @endif
    @if (isset($requests))
        <div class="md:col-span-2"><label for="description">Instruksi kerja <span class="font-normal text-slate-400">(opsional)</span></label><textarea id="description" name="description" rows="4" class="w-full">{{ old('description') }}</textarea></div>
    @endif
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('work-orders.index') }}" class="btn-secondary">Batal</a><button class="btn-primary">Simpan work order</button></div>
