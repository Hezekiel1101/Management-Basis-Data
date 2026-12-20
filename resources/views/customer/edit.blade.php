@extends('layouts.app')

@section('title', 'Edit Customer — Arsenio Jaya Abadi')
@section('page_title', 'Edit Customer')
@section('page_description', 'Perbarui data pelanggan di sistem.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @include('customer._form', [
        'customer' => $customer,
        'action' => route('customer.update', $customer),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
