<form class="master-data-form-card" action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="tanggal_nota">Tanggal Nota</label>
        <input
            class="master-data-input"
            id="tanggal_nota"
            name="tanggal_nota"
            type="date"
            value="{{ old('tanggal_nota', isset($nota) ? \Illuminate\Support\Carbon::parse($nota->tanggal_nota)->format('Y-m-d') : now()->format('Y-m-d')) }}"
            required
        >
        @error('tanggal_nota')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="id_customer">Customer</label>
        <select class="master-data-input" id="id_customer" name="id_customer" required>
            <option value="">Pilih customer</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id_customer }}" @selected(old('id_customer', $nota->id_customer ?? '') == $customer->id_customer)>
                    {{ $customer->nama_customer }}
                </option>
            @endforeach
        </select>
        @error('id_customer')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    @if ($customers->isEmpty())
        <div class="master-data-alert">Data customer belum tersedia. Tambahkan customer terlebih dahulu.</div>
    @endif

    <div class="master-data-form-actions">
        <button class="master-data-button master-data-button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="master-data-button master-data-button-cancel" href="{{ route('nota.index') }}">Batal</a>
    </div>
</form>
