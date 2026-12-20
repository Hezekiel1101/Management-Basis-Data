@extends('layouts.app')

@section('title', 'Daftar Barang — Arsenio Jaya Abadi')
@section('page_title', 'Daftar Produk')
@section('page_description', 'Kelola data barang inventaris yang terdaftar di sistem.')

@push('styles')
    @include('barang._styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="barang-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="barang-card" aria-labelledby="barang-list-title">
        <div class="barang-card-header">
            <h2 id="barang-list-title">Semua Produk</h2>
            <a href="{{ route('barang.create') }}" class="barang-button barang-button-primary">+ Tambah Produk</a>
        </div>
        <div class="barang-table-wrap" style="overflow-x: auto;">
            <table class="barang-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $index => $barang)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->satuan }}</td>
                            <td>Rp {{ number_format((int) $barang->harga_beli, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((int) $barang->harga_jual, 0, ',', '.') }}</td>
                            <td class="barang-actions">
                                <div class="barang-actions-row">
                                    <a href="{{ route('barang.edit', $barang) }}" class="barang-button barang-button-edit">Edit</a>
                                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="barang-delete-form" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="barang-button barang-button-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="barang-empty">Data barang belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
