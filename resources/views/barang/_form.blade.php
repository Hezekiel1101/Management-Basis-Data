<form action="{{ $action }}" method="POST" class="barang-form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="barang-form-group">
        <label for="nama_barang">Nama Barang</label>
        <input id="nama_barang" type="text" name="nama_barang" class="barang-input" maxlength="100" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" required>
        @error('nama_barang')
            <span class="barang-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="barang-form-group">
        <label for="satuan">Satuan</label>
        <input id="satuan" type="text" name="satuan" class="barang-input" maxlength="50" placeholder="Pcs, Kg, Box..." value="{{ old('satuan', $barang->satuan ?? '') }}" required>
        @error('satuan')
            <span class="barang-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="barang-form-group">
        <label for="harga_beli">Harga Beli (Rp)</label>
        <input id="harga_beli" type="number" name="harga_beli" class="barang-input" min="0" step="1" value="{{ old('harga_beli', $barang->harga_beli ?? '') }}" required>
        @error('harga_beli')
            <span class="barang-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="barang-form-group">
        <label for="harga_jual">Harga Jual (Rp)</label>
        <input id="harga_jual" type="number" name="harga_jual" class="barang-input" min="1" step="1" value="{{ old('harga_jual', $barang->harga_jual ?? '') }}" required>
        @error('harga_jual')
            <span class="barang-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="barang-form-group">
        <label for="keterangan">Keterangan (opsional)</label>
        <textarea id="keterangan" name="keterangan" class="barang-input" rows="3">{{ old('keterangan', $barang->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <span class="barang-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="barang-form-actions">
        <button type="submit" class="barang-button barang-button-primary">{{ $submitLabel }}</button>
        <a href="{{ route('barang.index') }}" class="barang-button barang-button-cancel">Batal</a>
    </div>
</form>
