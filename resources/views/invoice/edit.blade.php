@extends('layouts.app')

@section('title', 'Edit Invoice — Arsenio Jaya Abadi')
@section('page_title', 'Edit Invoice')
@section('page_description', 'Perbarui informasi invoice di sistem.')

@push('styles')
    @include('shared._master-data-styles')
    @include('invoice._styles')
@endpush

@section('content')
    @include('invoice._form', [
        'invoice' => $invoice,
        'suppliers' => $suppliers,
        'action' => route('invoice.update', $invoice),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
