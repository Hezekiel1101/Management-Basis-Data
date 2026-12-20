@extends('layouts.app')

@section('title', 'Tambah Petugas — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Petugas Baru')
@section('page_description', 'Masukkan nama petugas yang akan ditambahkan.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @include('petugas._form', [
        'petugas' => null,
        'action' => route('petugas.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan',
    ])
@endsection
