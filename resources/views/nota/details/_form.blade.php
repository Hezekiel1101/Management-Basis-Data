<form class="master-data-form-card" action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="id_barang">Barang</label>
        <select class="master-data-input" id="id_barang" name="id_barang" required>
            <option value="">Pilih barang</option>
            @foreach ($barangs as $barang)
                <option value="{{ $barang->id_barang }}" @selected(old('id_barang', $detailNota->id_barang ?? '') == $barang->id_barang)>
                    {{ $barang->nama_barang }} — Rp {{ number_format((int) $barang->harga_jual, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        @error('id_barang')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="banyaknya">Banyaknya</label>
        <input
            class="master-data-input"
            id="banyaknya"
            name="banyaknya"
            type="number"
            min="1"
            step="1"
            value="{{ old('banyaknya', $detailNota->banyaknya ?? 1) }}"
            required
        >
        @error('banyaknya')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    @if ($barangs->isEmpty())
        <div class="master-data-alert">Data barang belum tersedia. Tambahkan barang terlebih dahulu.</div>
    @endif

    <div class="master-data-form-actions">
        <button class="master-data-button master-data-button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="master-data-button master-data-button-cancel" href="{{ route('nota.details.index', $nota) }}">Batal</a>
    </div>
</form>
