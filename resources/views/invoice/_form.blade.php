<form action="{{ $action }}" method="POST" class="master-data-form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="no_invoice">Nomor Invoice</label>
        <input id="no_invoice" type="text" name="no_invoice" class="master-data-input" maxlength="50" value="{{ old('no_invoice', $invoice->no_invoice ?? '') }}" required>
        @error('no_invoice')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="id_supplier">Supplier</label>
        <select id="id_supplier" name="id_supplier" class="master-data-input" required>
            <option value="">-- Pilih Supplier --</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id_supplier }}" {{ (string) old('id_supplier', $invoice->id_supplier ?? '') === (string) $supplier->id_supplier ? 'selected' : '' }}>
                    {{ $supplier->nama_supplier }}
                </option>
            @endforeach
        </select>
        @error('id_supplier')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="payment">Metode Pembayaran</label>
        <input id="payment" type="text" name="payment" class="master-data-input" maxlength="50" placeholder="Contoh: Transfer / Cash" value="{{ old('payment', $invoice->payment ?? '') }}" required>
        @error('payment')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="tanggal">Tanggal</label>
        <input id="tanggal" type="date" name="tanggal" class="master-data-input" value="{{ old('tanggal', $invoice->tanggal ?? now()->toDateString()) }}" required>
        @error('tanggal')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="jatuh_tempo">Jatuh Tempo</label>
        <input id="jatuh_tempo" type="date" name="jatuh_tempo" class="master-data-input" value="{{ old('jatuh_tempo', $invoice->jatuh_tempo ?? '') }}" required>
        @error('jatuh_tempo')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-actions">
        <button type="submit" class="master-data-button master-data-button-primary">{{ $submitLabel }}</button>
        <a href="{{ route('invoice.index') }}" class="master-data-button master-data-button-cancel">Batal</a>
    </div>
</form>
