@extends('layouts.app')

@section('title', 'Edit Supplier — Arsenio Jaya Abadi')
@section('page_title', 'Edit Supplier')
@section('page_description', 'Perbarui informasi supplier di sistem.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @include('supplier._form', [
        'supplier' => $supplier,
        'action' => route('supplier.update', $supplier),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
