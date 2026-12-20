<form action="{{ $action }}" method="POST" class="master-data-form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="nama_supplier">Nama Supplier</label>
        <input id="nama_supplier" type="text" name="nama_supplier" class="master-data-input" maxlength="100" value="{{ old('nama_supplier', $supplier->nama_supplier ?? '') }}" required>
        @error('nama_supplier')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="alamat">Alamat</label>
        <input id="alamat" type="text" name="alamat" class="master-data-input" value="{{ old('alamat', $supplier->alamat ?? '') }}" required>
        @error('alamat')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="nomor_telepon">Nomor Telepon</label>
        <input id="nomor_telepon" type="text" name="nomor_telepon" class="master-data-input" maxlength="20" value="{{ old('nomor_telepon', $supplier->nomor_telepon ?? '') }}" required>
        @error('nomor_telepon')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" class="master-data-input" maxlength="100" value="{{ old('email', $supplier->email ?? '') }}" required>
        @error('email')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-actions">
        <button type="submit" class="master-data-button master-data-button-primary">{{ $submitLabel }}</button>
        <a href="{{ route('supplier.index') }}" class="master-data-button master-data-button-cancel">Batal</a>
    </div>
</form>
