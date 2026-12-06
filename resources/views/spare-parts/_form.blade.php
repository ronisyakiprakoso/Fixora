@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div><label for="part_code">Kode barang <span class="font-normal text-slate-400">(otomatis jika kosong)</span></label><input id="part_code" name="part_code" value="{{ old('part_code', $sparePart->part_code ?? '') }}" class="w-full"><x-input-error :messages="$errors->get('part_code')" class="mt-1" /></div>
    <div><label for="name">Nama barang</label><input id="name" name="name" value="{{ old('name', $sparePart->name ?? '') }}" required class="w-full"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
    <div><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $sparePart->category ?? '') }}" class="w-full"></div>
    <div><label for="unit">Satuan</label><input id="unit" name="unit" value="{{ old('unit', $sparePart->unit ?? 'pcs') }}" required class="w-full"></div>
    <div><label for="stock_quantity">Jumlah stok</label><input id="stock_quantity" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $sparePart->stock_quantity ?? 0) }}" required class="w-full"></div>
    <div><label for="minimum_stock">Batas stok minimum</label><input id="minimum_stock" type="number" min="0" name="minimum_stock" value="{{ old('minimum_stock', $sparePart->minimum_stock ?? 0) }}" required class="w-full"></div>
    <div><label for="unit_cost">Harga satuan</label><input id="unit_cost" type="number" min="0" step="0.01" name="unit_cost" value="{{ old('unit_cost', $sparePart->unit_cost ?? 0) }}" required class="w-full"></div>
    <div><label for="storage_location">Lokasi penyimpanan</label><input id="storage_location" name="storage_location" value="{{ old('storage_location', $sparePart->storage_location ?? '') }}" class="w-full"></div>
    @if ($sparePart->exists)
        <div><label for="is_active">Status item</label><select id="is_active" name="is_active" class="w-full"><option value="1" @selected((string) old('is_active', (int) $sparePart->is_active) === '1')>Aktif</option><option value="0" @selected((string) old('is_active', (int) $sparePart->is_active) === '0')>Tidak aktif</option></select></div>
        <div><label for="stock_adjustment_reason">Alasan penyesuaian stok</label><input id="stock_adjustment_reason" name="stock_adjustment_reason" value="{{ old('stock_adjustment_reason') }}" placeholder="Contoh: stok opname" class="w-full"><x-input-error :messages="$errors->get('stock_adjustment_reason')" class="mt-1" /></div>
    @else
        <input type="hidden" name="is_active" value="1">
    @endif
    <div class="md:col-span-2"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="3" class="w-full">{{ old('description', $sparePart->description ?? '') }}</textarea></div>
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('spare-parts.index') }}" class="btn-secondary">Batal</a><button class="btn-primary">Simpan suku cadang</button></div>
