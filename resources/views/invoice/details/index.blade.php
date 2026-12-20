@extends('layouts.app')

@section('title', 'Detail Invoice — Arsenio Jaya Abadi')
@section('page_title', 'Detail Invoice ' . $invoice->no_invoice)
@section('page_description', 'Rincian barang dalam data invoice.')

@push('styles')
    @include('shared._master-data-styles')
    @include('invoice._styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="master-data-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="master-data-card" aria-labelledby="invoice-detail-title">
        <div class="master-data-card-header">
            <h2 id="invoice-detail-title">Barang pada Invoice</h2>
            <div class="invoice-actions">
                <a href="{{ route('invoice.details.create', $invoice) }}" class="master-data-button master-data-button-primary">+ Tambah Barang</a>
                <a href="{{ route('invoice.cetak', $invoice) }}" target="_blank" rel="noopener" class="master-data-button invoice-button-print">Cetak Invoice</a>
                <a href="{{ route('invoice.index') }}" class="master-data-button master-data-button-cancel">Kembali</a>
            </div>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $index => $detail)
                        @php
                            $storedAmount = (int) ($detail->amount ?? 0);
                            $unitPrice = $storedAmount > 0 && $detail->quantity > 0
                                ? (int) ($storedAmount / $detail->quantity)
                                : (int) ($detail->barang->harga_jual ?? 0);
                            $lineAmount = $storedAmount > 0 ? $storedAmount : ($detail->quantity * $unitPrice);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td class="currency-nowrap">Rp {{ number_format((int) $lineAmount, 0, ',', '.') }}</td>
                            <td class="master-data-actions">
                                <div class="invoice-actions invoice-actions-row">
                                    <a href="{{ route('invoice.details.edit', [$invoice, $detail->id_detail_invoice]) }}" class="master-data-button master-data-button-edit">Edit</a>
                                    <form action="{{ route('invoice.details.destroy', [$invoice, $detail->id_detail_invoice]) }}" method="POST" class="master-data-delete-form" onsubmit="return confirm('Yakin ingin menghapus barang ini dari invoice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="master-data-button master-data-button-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="master-data-empty">Belum ada barang pada invoice ini.</td>
                        </tr>
                    @endforelse
                    <tr class="invoice-detail-total">
                        <td colspan="3" class="invoice-total-label">Total Keseluruhan</td>
                        <td colspan="2" class="currency-nowrap">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
