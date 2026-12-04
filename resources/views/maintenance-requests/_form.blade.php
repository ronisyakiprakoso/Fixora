@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2"><label for="title">Judul permintaan</label><input id="title" name="title" value="{{ old('title', $maintenanceRequest->title ?? '') }}" required class="w-full"><x-input-error :messages="$errors->get('title')" class="mt-1" /></div>
    <div><label for="location_id">Lokasi</label><select id="location_id" name="location_id" required class="w-full"><option value="">Pilih lokasi</option>@foreach ($locations as $location)<option value="{{ $location->id }}" @selected((string) old('location_id', $maintenanceRequest->location_id ?? '') === (string) $location->id)>{{ $location->name }}</option>@endforeach</select><x-input-error :messages="$errors->get('location_id')" class="mt-1" /></div>
    <div><label for="asset_id">Aset <span class="font-normal text-slate-400">(opsional)</span></label><select id="asset_id" name="asset_id" class="w-full"><option value="">Tidak terkait aset tertentu</option>@foreach ($assets as $asset)<option value="{{ $asset->id }}" @selected((string) old('asset_id', $maintenanceRequest->asset_id ?? '') === (string) $asset->id)>{{ $asset->asset_code }} · {{ $asset->name }}</option>@endforeach</select><x-input-error :messages="$errors->get('asset_id')" class="mt-1" /></div>
    <div><label for="priority">Prioritas</label><select id="priority" name="priority" class="w-full">@foreach (['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi', 'urgent' => 'Darurat'] as $value => $label)<option value="{{ $value }}" @selected(old('priority', $maintenanceRequest->priority ?? 'medium') === $value)>{{ $label }}</option>@endforeach</select></div>
    @if (isset($isManager) && $isManager)
        @if ($canUpdateStatus ?? true)
            <div><label for="status">Status</label><select id="status" name="status" class="w-full">@foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $maintenanceRequest->status) === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="md:col-span-2"><label for="rejection_reason">Alasan penolakan <span class="font-normal text-slate-400">(wajib jika ditolak)</span></label><textarea id="rejection_reason" name="rejection_reason" rows="2" class="w-full">{{ old('rejection_reason', $maintenanceRequest->rejection_reason) }}</textarea></div>
        @else
            <div class="md:col-span-2 rounded-md bg-sunken p-3 text-sm text-text-2">Status permintaan mengikuti progres work order dan diperbarui melalui tugas teknisi.</div>
        @endif
    @endif
    <div class="md:col-span-2"><label for="description">Deskripsi kerusakan</label><textarea id="description" name="description" rows="5" required class="w-full">{{ old('description', $maintenanceRequest->description ?? '') }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-1" /></div>
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('maintenance-requests.index') }}" class="btn-secondary">Batal</a><button class="btn-primary">Simpan permintaan</button></div>
