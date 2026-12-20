@extends('layouts.app')

@section('title', 'Tambah Barang Invoice — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Barang ke Invoice')
@section('page_description', 'Invoice ' . $invoice->no_invoice)

@push('styles')
    @include('shared._master-data-styles')
    @include('invoice._styles')
@endpush

@section('content')
    @include('invoice.details._form', [
        'invoice' => $invoice,
        'detailInvoice' => null,
        'barangs' => $barangs,
        'action' => route('invoice.details.store', $invoice),
        'method' => 'POST',
        'submitLabel' => 'Simpan',
    ])
@endsection
