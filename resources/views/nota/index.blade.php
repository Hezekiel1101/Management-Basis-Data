@extends('layouts.app')

@section('title', 'Nota — Arsenio Jaya Abadi')
@section('page_title', 'Daftar Nota')
@section('page_description', 'Kelola data transaksi nota yang terdaftar di sistem.')

@push('styles')
    @include('shared._master-data-styles')
    @include('nota._styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="master-data-alert">{{ session('success') }}</div>
    @endif

    <section class="master-data-card">
        <div class="master-data-card-header">
            <h2>Semua Nota</h2>
            <a class="master-data-button master-data-button-primary" href="{{ route('nota.create') }}">+ Tambah Nota</a>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>Id Nota</th>
                        <th class="nota-nowrap">Tanggal</th>
                        <th>Customer</th>
                        <th>Petugas</th>
                        <th class="nota-nowrap">Total Bayar</th>
                        <th class="nota-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notas as $nota)
                        <tr>
                            <td class="nota-id">{{ $nota->id_nota }}</td>
                            <td class="nota-nowrap">{{ $nota->tanggal_nota ? \Illuminate\Support\Carbon::parse($nota->tanggal_nota)->format('d-m-Y') : '-' }}</td>
                            <td>{{ $nota->customer?->nama_customer ?? '-' }}</td>
                            <td>{{ $nota->petugas?->nama_petugas ?? '-' }}</td>
                            <td class="nota-nowrap">Rp {{ number_format((int) $nota->total_bayar, 0, ',', '.') }}</td>
                            <td class="master-data-actions nota-nowrap">
                                <div class="nota-row-actions">
                                    <a class="master-data-button nota-button-details" href="{{ route('nota.details.index', $nota) }}">Detail</a>
                                    <a class="master-data-button master-data-button-edit" href="{{ route('nota.edit', $nota) }}">Ubah</a>
                                    <a class="master-data-button nota-button-print" href="{{ route('nota.cetak', $nota) }}" target="_blank" rel="noopener">Cetak</a>
                                    <form class="master-data-delete-form" action="{{ route('nota.destroy', $nota) }}" method="POST" onsubmit="return confirm('Hapus nota ini beserta semua detailnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="master-data-button master-data-button-delete" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="master-data-empty" colspan="6">Data nota belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
