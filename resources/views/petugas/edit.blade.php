@extends('layouts.app')

@section('title', 'Edit Petugas — Arsenio Jaya Abadi')
@section('page_title', 'Edit Data Petugas')
@section('page_description', 'Perbarui informasi petugas di sistem.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @include('petugas._form', [
        'petugas' => $petugas,
        'action' => route('petugas.update', $petugas),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
