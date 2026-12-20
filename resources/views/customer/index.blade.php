@extends('layouts.app')

@section('title', 'Daftar Customer — Arsenio Jaya Abadi')
@section('page_title', 'Daftar Customer')
@section('page_description', 'Kelola data pelanggan yang terdaftar di sistem.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="master-data-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="master-data-card" aria-labelledby="customer-list-title">
        <div class="master-data-card-header">
            <h2 id="customer-list-title">Semua Customer</h2>
            <a href="{{ route('customer.create') }}" class="master-data-button master-data-button-primary">+ Tambah Customer</a>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $index => $customer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $customer->nama_customer }}</td>
                            <td class="master-data-actions">
                                <div class="master-data-actions-row">
                                    <a href="{{ route('customer.edit', $customer) }}" class="master-data-button master-data-button-edit">Edit</a>
                                    <form action="{{ route('customer.destroy', $customer) }}" method="POST" class="master-data-delete-form" onsubmit="return confirm('Yakin ingin menghapus customer ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="master-data-button master-data-button-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="master-data-empty">Data customer belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
