@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div><label for="building_id">Gedung</label><select id="building_id" name="building_id" required class="w-full"><option value="">Pilih gedung</option>@foreach ($buildings as $building)<option value="{{ $building->id }}" @selected((string) old('building_id', $location->building_id ?? '') === (string) $building->id)>{{ $building->name }}</option>@endforeach</select><x-input-error :messages="$errors->get('building_id')" class="mt-1" /></div>
    <div><label for="location_code">Kode lokasi</label><input id="location_code" name="location_code" value="{{ old('location_code', $location->location_code ?? '') }}" required class="w-full"><x-input-error :messages="$errors->get('location_code')" class="mt-1" /></div>
    <div><label for="name">Nama lokasi</label><input id="name" name="name" value="{{ old('name', $location->name ?? '') }}" required class="w-full"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
    <div><label for="floor">Lantai</label><input id="floor" name="floor" value="{{ old('floor', $location->floor ?? '') }}" class="w-full"></div>
    <div class="md:col-span-2"><label for="description">Keterangan</label><textarea id="description" name="description" rows="3" class="w-full">{{ old('description', $location->description ?? '') }}</textarea></div>
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('locations.index') }}" class="btn-secondary">Batal</a><button class="btn-primary">Simpan lokasi</button></div>
