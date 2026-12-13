@extends('layout')
@section('judul', 'Laporan')
@section('isi')
<h3>Laporan Perpustakaan Jambi</h3>
<p>Periode {{ \Illuminate\Support\Carbon::parse($dari)->format('d-m-Y') }} sampai {{ \Illuminate\Support\Carbon::parse($sampai)->format('d-m-Y') }}</p>
<form class="row g-2 mb-3 no-print">
    <div class="col-auto"><input type="date" class="form-control" name="dari" value="{{ $dari }}" aria-label="Dari tanggal"></div>
    <div class="col-auto"><input type="date" class="form-control" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal"></div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button>
        @if (auth()->user()->role === 'admin') <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak Laporan</button> @endif</div>
</form>
<h5>Peminjaman</h5>
<div class="table-responsive"><table class="table table-bordered bg-white">
    <tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Tanggal</th><th>Status</th></tr>
    @forelse ($pinjam as $p)
        <tr><td>{{ $p->kode_peminjaman }}</td><td>{{ $p->anggota->nama }}</td>
            <td>{{ $p->detail->map(fn ($d) => $d->buku->judul.' ('.$d->jumlah.')')->join(', ') }}</td>
            <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td><td>{{ ucfirst($p->status) }}</td></tr>
    @empty <tr><td colspan="5">Tidak ada data.</td></tr> @endforelse
</table></div>
<h5>Pengembalian</h5>
<div class="table-responsive"><table class="table table-bordered bg-white">
    <tr><th>Kode</th><th>Anggota</th><th>Tanggal</th><th>Kondisi</th><th>Denda</th></tr>
    @forelse ($kembali as $k)
        <tr><td>{{ $k->kode_pengembalian }}</td><td>{{ $k->peminjaman->anggota->nama }}</td>
            <td>{{ $k->tanggal_kembali->format('d-m-Y') }}</td><td>{{ $k->kondisi_buku }}</td>
            <td>Rp{{ number_format($k->denda, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="5">Tidak ada data.</td></tr> @endforelse
    <tr><th colspan="4">Total Denda</th><th>Rp{{ number_format($kembali->sum('denda'), 0, ',', '.') }}</th></tr>
</table></div>
@endsection
