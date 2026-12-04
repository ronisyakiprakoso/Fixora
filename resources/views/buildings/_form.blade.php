@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div><label for="building_code">Kode gedung</label><input id="building_code" name="building_code" value="{{ old('building_code', $building->building_code ?? '') }}" required class="w-full"><x-input-error :messages="$errors->get('building_code')" class="mt-1" /></div>
    <div><label for="name">Nama gedung</label><input id="name" name="name" value="{{ old('name', $building->name ?? '') }}" required class="w-full"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
    <div class="md:col-span-2"><label for="address">Alamat</label><textarea id="address" name="address" rows="3" required class="w-full">{{ old('address', $building->address ?? '') }}</textarea><x-input-error :messages="$errors->get('address')" class="mt-1" /></div>
    <div><label for="status">Status</label><select id="status" name="status" class="w-full"><option value="active" @selected(old('status', $building->status ?? 'active') === 'active')>Aktif</option><option value="inactive" @selected(old('status', $building->status ?? '') === 'inactive')>Tidak aktif</option></select></div>
    <div class="md:col-span-2"><label for="description">Keterangan</label><textarea id="description" name="description" rows="3" class="w-full">{{ old('description', $building->description ?? '') }}</textarea></div>
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('buildings.index') }}" class="btn-secondary">Batal</a><button class="btn-primary">Simpan</button></div>
