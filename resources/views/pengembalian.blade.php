@extends('layout')
@section('judul', 'Data Pengembalian')
@section('isi')
<div class="d-flex flex-wrap gap-2 mb-3">
    <h3 class="me-auto">Data Pengembalian</h3>
    <a class="btn btn-primary" href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}">Proses Pengembalian</a>
</div>
<div class="card table-responsive"><table class="table mb-0">
    <thead><tr><th>Kode</th><th>Peminjaman</th><th>Anggota</th><th>Tanggal</th><th>Kondisi</th><th>Denda</th></tr></thead>
    <tbody>
    @forelse ($data as $k)
        <tr><td>{{ $k->kode_pengembalian }}</td>
            <td><a href="{{ route('peminjaman.show', $k->peminjaman) }}">{{ $k->peminjaman->kode_peminjaman }}</a></td>
            <td>{{ $k->peminjaman->anggota->nama }}</td><td>{{ $k->tanggal_kembali->format('d-m-Y') }}</td>
            <td>{{ $k->kondisi_buku }}</td><td>Rp{{ number_format($k->denda, 0, ',', '.') }}</td></tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada pengembalian.</td></tr>
    @endforelse
    </tbody>
</table></div>
@endsection
