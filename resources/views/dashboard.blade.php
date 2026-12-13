@extends('layout')
@section('judul', 'Dashboard')
@section('isi')
<h3>Dashboard</h3>
<div class="row g-3 my-2">
    @foreach ($kartu as [$label, $angka, $ikon])
    <div class="col-6 col-xl"><div class="card h-100"><div class="card-body">
        <i class="bi bi-{{ $ikon }} fs-3 angka"></i>
        <div class="fs-2">{{ $angka }}</div><div class="text-muted">{{ $label }}</div>
    </div></div></div>
    @endforeach
</div>
<h5 class="mt-4">Transaksi Terbaru</h5>
@include('peminjaman.tabel')
@endsection
