@extends('layouts.app')

@section('title', 'Ubah Nota — Arsenio Jaya Abadi')
@section('page_title', 'Ubah Nota')
@section('page_description', 'Perbarui tanggal atau customer nota.')

@push('styles')
    @include('shared._master-data-styles')
    @include('nota._styles')
@endpush

@section('content')
    @include('nota._form', [
        'nota' => $nota,
        'customers' => $customers,
        'action' => route('nota.update', $nota),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
