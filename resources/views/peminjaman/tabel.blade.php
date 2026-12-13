<div class="card table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Anggota</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Buku</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($data as $p)
        <tr>
            <td>{{ $p->kode_peminjaman }}</td><td>{{ $p->anggota->nama }}</td>
            <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td><td>{{ $p->tanggal_jatuh_tempo->format('d-m-Y') }}</td>
            <td>{{ $p->detail->sum('jumlah') }}</td>
            <td><span class="badge {{ $p->status === 'selesai' ? 'text-bg-success' : 'text-bg-warning' }}">{{ ucfirst($p->status) }}</span></td>
            <td><a class="btn btn-sm btn-outline-secondary" href="{{ route('peminjaman.show', $p) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table></div>
