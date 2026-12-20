@extends('layouts.app')

@section('title', 'Tambah Nota — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Nota')
@section('page_description', 'Buat transaksi nota baru untuk customer.')

@push('styles')
    @include('shared._master-data-styles')
    @include('nota._styles')
@endpush

@section('content')
    @include('nota._form', [
        'nota' => null,
        'customers' => $customers,
        'action' => route('nota.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan dan Tambah Barang',
    ])
@endsection
