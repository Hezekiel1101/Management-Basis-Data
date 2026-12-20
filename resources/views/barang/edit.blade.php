@extends('layouts.app')

@section('title', 'Edit Barang — Arsenio Jaya Abadi')
@section('page_title', 'Edit Produk')
@section('page_description', 'Perbarui informasi produk di bawah ini.')

@push('styles')
    @include('barang._styles')
@endpush

@section('content')
    @include('barang._form', [
        'barang' => $barang,
        'action' => route('barang.update', $barang),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
