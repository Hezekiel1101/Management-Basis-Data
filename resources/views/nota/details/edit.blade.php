@extends('layouts.app')

@section('title', 'Ubah Barang Nota — Arsenio Jaya Abadi')
@section('page_title', 'Ubah Barang Nota')
@section('page_description', 'Perbarui barang atau jumlah pada nota #' . $nota->id_nota . '.')

@push('styles')
    @include('shared._master-data-styles')
    @include('nota._styles')
@endpush

@section('content')
    @include('nota.details._form', [
        'nota' => $nota,
        'detailNota' => $detailNota,
        'barangs' => $barangs,
        'action' => route('nota.details.update', [$nota, $detailNota->id_detail_nota]),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
