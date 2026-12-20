@extends('layouts.app')

@section('title', 'Daftar Invoice — Arsenio Jaya Abadi')
@section('page_title', 'Daftar Invoice')
@section('page_description', 'Kelola data invoice masuk dari supplier.')

@push('styles')
    @include('shared._master-data-styles')
    @include('invoice._styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="master-data-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="master-data-card" aria-labelledby="invoice-list-title">
        <div class="master-data-card-header">
            <h2 id="invoice-list-title">Semua Invoice</h2>
            <a href="{{ route('invoice.create') }}" class="master-data-button master-data-button-primary">+ Tambah Invoice</a>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th class="invoice-nowrap">Tanggal</th>
                        <th class="invoice-nowrap">Jatuh Tempo</th>
                        <th>Supplier</th>
                        <th>Petugas</th>
                        <th>Payment</th>
                        <th class="invoice-nowrap">Total Bayar</th>
                        <th class="invoice-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->no_invoice }}</td>
                            <td class="invoice-nowrap">{{ $invoice->tanggal ? \Carbon\Carbon::parse($invoice->tanggal)->format('d-m-Y') : '-' }}</td>
                            <td class="invoice-nowrap">{{ $invoice->jatuh_tempo ? \Carbon\Carbon::parse($invoice->jatuh_tempo)->format('d-m-Y') : '-' }}</td>
                            <td>{{ $invoice->supplier->nama_supplier ?? '-' }}</td>
                            <td>{{ $invoice->petugas->nama_petugas ?? '-' }}</td>
                            <td>{{ $invoice->payment }}</td>
                            <td class="invoice-nowrap"><strong>Rp {{ number_format($invoice->total_bayar, 0, ',', '.') }}</strong></td>
                            <td class="master-data-actions invoice-nowrap">
                                <div class="invoice-actions invoice-actions-row">
                                    <a href="{{ route('invoice.details.index', $invoice) }}" class="master-data-button invoice-button-details">Detail</a>
                                    <a href="{{ route('invoice.edit', $invoice) }}" class="master-data-button master-data-button-edit">Ubah</a>
                                    <a href="{{ route('invoice.cetak', $invoice) }}" target="_blank" rel="noopener" class="master-data-button invoice-button-print">Cetak</a>
                                    <form action="{{ route('invoice.destroy', $invoice) }}" method="POST" class="master-data-delete-form" onsubmit="return confirm('Yakin ingin menghapus invoice ini beserta detailnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="master-data-button master-data-button-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="master-data-empty">Data invoice belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
