@extends('layouts.app')

@section('title', 'Detail Nota — Arsenio Jaya Abadi')
@section('page_title', 'Detail Nota #' . $nota->id_nota)
@section('page_description', 'Daftar barang pada transaksi nota ini.')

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
            <div>
                <h2>Nota #{{ $nota->id_nota }}</h2>
                <p style="margin-top: 6px; color: var(--muted); font-size: 13px;">
                    {{ $nota->customer?->nama_customer ?? '-' }}
                    · {{ $nota->tanggal_nota ? \Illuminate\Support\Carbon::parse($nota->tanggal_nota)->format('d-m-Y') : '-' }}
                </p>
            </div>
            <div class="nota-actions">
                <a class="master-data-button master-data-button-primary" href="{{ route('nota.details.create', $nota) }}">+ Tambah Barang</a>
                <a class="master-data-button nota-button-print" href="{{ route('nota.cetak', $nota) }}" target="_blank" rel="noopener">Cetak</a>
                <a class="master-data-button master-data-button-cancel" href="{{ route('nota.index') }}">Kembali</a>
            </div>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga Satuan</th>
                        <th>Banyaknya</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        @php
                            $storedSubtotal = (int) ($detail->subtotal ?? 0);
                            $unitPrice = $storedSubtotal > 0 && $detail->banyaknya > 0
                                ? (int) ($storedSubtotal / $detail->banyaknya)
                                : (int) ($detail->barang?->harga_jual ?? 0);
                            $subtotal = $storedSubtotal > 0
                                ? $storedSubtotal
                                : (int) $detail->banyaknya * $unitPrice;
                        @endphp
                        <tr>
                            <td>{{ $detail->barang?->nama_barang ?? 'Barang tidak tersedia' }}</td>
                            <td class="currency-nowrap">Rp {{ number_format($unitPrice, 0, ',', '.') }}</td>
                            <td>{{ $detail->banyaknya }}</td>
                            <td class="currency-nowrap">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td class="master-data-actions">
                                <div class="nota-row-actions">
                                    <a class="master-data-button master-data-button-edit" href="{{ route('nota.details.edit', [$nota, $detail->id_detail_nota]) }}">Ubah</a>
                                    <form class="master-data-delete-form" action="{{ route('nota.details.destroy', [$nota, $detail->id_detail_nota]) }}" method="POST" onsubmit="return confirm('Hapus barang ini dari nota?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="master-data-button master-data-button-delete" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="master-data-empty" colspan="5">Belum ada barang pada nota ini.</td>
                        </tr>
                    @endforelse
                    <tr class="nota-detail-total">
                        <td colspan="3">Total Bayar</td>
                        <td colspan="2" class="currency-nowrap">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
