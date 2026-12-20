<form action="{{ $action }}" method="POST" class="master-data-form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="master-data-form-group">
        <label for="nama_petugas">Nama Petugas</label>
        <input id="nama_petugas" type="text" name="nama_petugas" class="master-data-input" maxlength="100" value="{{ old('nama_petugas', $petugas->nama_petugas ?? '') }}" required>
        @error('nama_petugas')
            <span class="master-data-field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="master-data-form-actions">
        <button type="submit" class="master-data-button master-data-button-primary">{{ $submitLabel }}</button>
        <a href="{{ route('petugas.index') }}" class="master-data-button master-data-button-cancel">Batal</a>
    </div>
</form>
