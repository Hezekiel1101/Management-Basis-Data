@extends('layouts.app')

@section('title', 'Tambah Barang — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Produk Baru')
@section('page_description', 'Masukkan informasi produk yang akan ditambahkan.')

@push('styles')
    @include('barang._styles')
@endpush

@section('content')
    @include('barang._form', [
        'barang' => null,
        'action' => route('barang.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan',
    ])
@endsection
