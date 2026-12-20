@extends('layouts.app')

@section('title', 'Tambah Invoice — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Invoice Baru')
@section('page_description', 'Masukkan informasi invoice dari supplier.')

@push('styles')
    @include('shared._master-data-styles')
    @include('invoice._styles')
@endpush

@section('content')
    @include('invoice._form', [
        'invoice' => null,
        'suppliers' => $suppliers,
        'action' => route('invoice.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan dan Tambah Barang',
    ])
@endsection
