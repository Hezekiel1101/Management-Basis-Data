@extends('layouts.app')

@section('title', 'Daftar Petugas — Arsenio Jaya Abadi')
@section('page_title', 'Daftar Petugas')
@section('page_description', 'Kelola data petugas yang terdaftar di sistem.')

@push('styles')
    @include('shared._master-data-styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="master-data-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="master-data-card" aria-labelledby="petugas-list-title">
        <div class="master-data-card-header">
            <h2 id="petugas-list-title">Semua Petugas</h2>
            <a href="{{ route('petugas.create') }}" class="master-data-button master-data-button-primary">+ Tambah Petugas</a>
        </div>
        <div class="master-data-table-wrap" style="overflow-x: auto;">
            <table class="master-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($petugas as $index => $petugasItem)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $petugasItem->nama_petugas }}</td>
                            <td class="master-data-actions">
                                <div class="master-data-actions-row">
                                    <a href="{{ route('petugas.edit', $petugasItem) }}" class="master-data-button master-data-button-edit">Edit</a>
                                    <form action="{{ route('petugas.destroy', $petugasItem) }}" method="POST" class="master-data-delete-form" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="master-data-button master-data-button-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="master-data-empty">Data petugas belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
