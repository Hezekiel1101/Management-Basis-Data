@extends('layouts.app')

@section('title', 'Edit Barang Invoice — Arsenio Jaya Abadi')
@section('page_title', 'Edit Barang Invoice')
@section('page_description', 'Perbarui produk atau quantity pada invoice ' . $invoice->no_invoice . '.')

@push('styles')
    @include('shared._master-data-styles')
    @include('invoice._styles')
@endpush

@section('content')
    @include('invoice.details._form', [
        'invoice' => $invoice,
        'detailInvoice' => $detailInvoice,
        'barangs' => $barangs,
        'action' => route('invoice.details.update', [$invoice, $detailInvoice->id_detail_invoice]),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
