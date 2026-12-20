@extends('layouts.app')

@section('title', 'Tambah Customer — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Customer Baru')
@section('page_description', 'Masukkan nama customer yang akan ditambahkan.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @include('customer._form', [
        'customer' => null,
        'action' => route('customer.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan',
    ])
@endsection
