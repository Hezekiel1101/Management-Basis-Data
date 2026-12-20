@extends('layouts.app')

@section('title', 'Daftar Supplier — Arsenio Jaya Abadi')
@section('page_title', 'Daftar Supplier')
@section('page_description', 'Kelola data supplier yang terdaftar di sistem.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="master-data-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="master-data-card" aria-labelledby="supplier-list-title">
        <div class="master-data-card-header">
            <h2 id="supplier-list-title">Semua Supplier</h2>
            <a href="{{ route('supplier.create') }}" class="master-data-button master-data-button-primary">+ Tambah Supplier</a>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $index => $supplier)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $supplier->nama_supplier }}</td>
                            <td>{{ $supplier->alamat }}</td>
                            <td>{{ $supplier->nomor_telepon }}</td>
                            <td>{{ $supplier->email }}</td>
                            <td class="master-data-actions">
                                <div class="master-data-actions-row">
                                    <a href="{{ route('supplier.edit', $supplier) }}" class="master-data-button master-data-button-edit">Edit</a>
                                    <form action="{{ route('supplier.destroy', $supplier) }}" method="POST" class="master-data-delete-form" onsubmit="return confirm('Yakin ingin menghapus supplier ini beserta invoice terkait?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="master-data-button master-data-button-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="master-data-empty">Data supplier belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
