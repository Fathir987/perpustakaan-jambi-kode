@extends('layout')
@section('judul', 'Detail Peminjaman')
@section('isi')
<h3>Detail Peminjaman {{ $p->kode_peminjaman }}</h3>
<div class="card card-body mb-3">
    <div>Anggota: {{ $p->anggota->nama }} ({{ $p->anggota->kode_anggota }})</div>
    <div>Petugas: {{ $p->user->name }}</div>
    <div>Tanggal pinjam: {{ $p->tanggal_pinjam->format('d-m-Y') }}</div>
    <div>Jatuh tempo: {{ $p->tanggal_jatuh_tempo->format('d-m-Y') }}</div>
    <div>Status: {{ ucfirst($p->status) }}</div>
    <ul class="mt-2 mb-0">@foreach ($p->detail as $d)<li>{{ $d->buku->judul }}: {{ $d->jumlah }} buku</li>@endforeach</ul>
</div>
@if ($k = $p->pengembalian)
    <div class="card card-body">
        <h5>Sudah Dikembalikan ({{ $k->kode_pengembalian }})</h5>
        <div>Tanggal: {{ $k->tanggal_kembali->format('d-m-Y') }}, diterima oleh {{ $k->user->name }}</div>
        <div>Kondisi: {{ $k->kondisi_buku }}</div>
        <div>Denda: Rp{{ number_format($k->denda, 0, ',', '.') }}</div>
        <div>Catatan: {{ $k->catatan ?: '-' }}</div>
    </div>
@else
    <form method="post" action="{{ route('peminjaman.kembali', $p) }}" class="card card-body">
        @csrf
        <h5>Pengembalian Buku</h5>
        <p>Denda jika dikembalikan hari ini: <strong>Rp{{ number_format($p->hitungDenda(now()->toDateString()), 0, ',', '.') }}</strong>. Denda akhir dihitung otomatis dari tanggal kembali.</p>
        <label class="form-label">Tanggal Kembali</label>
        <input type="date" class="form-control mb-2" name="tanggal_kembali" value="{{ now()->toDateString() }}" required>
        <label class="form-label">Kondisi Buku</label>
        <select class="form-select mb-2" name="kondisi_buku"><option>Baik</option><option>Rusak Ringan</option><option>Rusak Berat</option></select>
        <label class="form-label">Catatan</label>
        <input class="form-control mb-3" name="catatan" maxlength="255">
        <button class="btn btn-primary">Simpan Pengembalian</button>
    </form>
@endif
@endsection
