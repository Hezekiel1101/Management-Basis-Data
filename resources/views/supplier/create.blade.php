@extends('layouts.app')

@section('title', 'Tambah Supplier — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Supplier Baru')
@section('page_description', 'Masukkan data supplier yang akan ditambahkan.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @include('supplier._form', [
        'supplier' => null,
        'action' => route('supplier.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan',
    ])
@endsection
