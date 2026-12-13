@extends('layout')
@section('judul', 'Data Peminjaman')
@section('isi')
<div class="d-flex flex-wrap gap-2 mb-3">
    <h3 class="me-auto">Data dan Riwayat Peminjaman</h3>
    <a class="btn btn-primary" href="{{ route('peminjaman.create') }}">Tambah Peminjaman</a>
</div>
<div class="btn-group mb-3">
    <a class="btn btn-outline-secondary" href="?">Semua</a>
    <a class="btn btn-outline-secondary" href="?status=dipinjam">Dipinjam</a>
    <a class="btn btn-outline-secondary" href="?status=selesai">Selesai</a>
</div>
@include('peminjaman.tabel')
@endsection
