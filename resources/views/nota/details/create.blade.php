@extends('layouts.app')

@section('title', 'Tambah Barang Nota — Arsenio Jaya Abadi')
@section('page_title', 'Tambah Barang ke Nota')
@section('page_description', 'Nota #' . $nota->id_nota)

@push('styles')
    @include('shared._master-data-styles')
    @include('nota._styles')
@endpush

@section('content')
    @include('nota.details._form', [
        'nota' => $nota,
        'detailNota' => null,
        'barangs' => $barangs,
        'action' => route('nota.details.store', $nota),
        'method' => 'POST',
        'submitLabel' => 'Simpan Barang',
    ])
@endsection
