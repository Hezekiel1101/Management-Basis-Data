<form action="{{ $action }}" method="POST" class="master-data-form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="id_barang">Pilih Barang</label>
        <select id="id_barang" name="id_barang" class="master-data-input" required>
            <option value="">-- Pilih Barang --</option>
            @foreach ($barangs as $barang)
                <option value="{{ $barang->id_barang }}" {{ (string) old('id_barang', $detailInvoice->id_barang ?? '') === (string) $barang->id_barang ? 'selected' : '' }}>
                    {{ $barang->nama_barang }} — Rp {{ number_format((int) $barang->harga_jual, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        @error('id_barang')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="quantity">Quantity</label>
        <input id="quantity" type="number" name="quantity" class="master-data-input" min="1" step="1" value="{{ old('quantity', $detailInvoice->quantity ?? 1) }}" required>
        @error('quantity')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-actions">
        <button type="submit" class="master-data-button master-data-button-primary">{{ $submitLabel }}</button>
        <a href="{{ route('invoice.details.index', $invoice) }}" class="master-data-button master-data-button-cancel">Batal</a>
    </div>
</form>
