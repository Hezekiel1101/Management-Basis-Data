<form action="{{ $action }}" method="POST" class="master-data-form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="nama_customer">Nama Customer</label>
        <input id="nama_customer" type="text" name="nama_customer" class="master-data-input" maxlength="100" value="{{ old('nama_customer', $customer->nama_customer ?? '') }}" required>
        @error('nama_customer')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-actions">
        <button type="submit" class="master-data-button master-data-button-primary">{{ $submitLabel }}</button>
        <a href="{{ route('customer.index') }}" class="master-data-button master-data-button-cancel">Batal</a>
    </div>
</form>
