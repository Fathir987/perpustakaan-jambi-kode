@extends('layout')
@section('judul', 'Tambah Peminjaman')
@section('isi')
<h3>Tambah Peminjaman</h3>
<form method="post" action="{{ route('peminjaman.store') }}" class="card card-body">
    @csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Anggota</label>
            <select class="form-select" name="anggota_id" required>
                <option value="">Pilih anggota</option>
                @foreach ($anggota as $a)<option value="{{ $a->id }}" @selected(old('anggota_id') == $a->id)>{{ $a->kode_anggota }} - {{ $a->nama }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Tanggal Pinjam</label>
            <input type="date" class="form-control" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required></div>
        <div class="col-md-4"><label class="form-label">Tanggal Jatuh Tempo</label>
            <input type="date" class="form-control" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', now()->addDays(7)->toDateString()) }}" required></div>
    </div>
    <h5 class="mt-4">Buku yang Dipinjam</h5>
    <div id="daftar">
        <div class="row g-2 mb-2 baris">
            <div class="col-7"><select class="form-select" name="buku_id[]" required>
                <option value="">Pilih buku</option>
                @foreach ($buku as $b)<option value="{{ $b->id }}">{{ $b->judul }} (stok {{ $b->stok }})</option>@endforeach
            </select></div>
            <div class="col-3"><input type="number" class="form-control" name="jumlah[]" value="1" min="1" required aria-label="Jumlah"></div>
            <div class="col-2"><button type="button" class="btn btn-outline-danger hapus" aria-label="Hapus baris"><i class="bi bi-trash"></i></button></div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-2">
        <button type="button" class="btn btn-outline-secondary" id="tambah">Tambah Buku Lain</button>
        <button class="btn btn-primary">Simpan Peminjaman</button>
    </div>
</form>
@endsection
@push('script')
<script>
const daftar = document.getElementById('daftar');
const contoh = daftar.firstElementChild.cloneNode(true);
document.getElementById('tambah').onclick = () => daftar.appendChild(contoh.cloneNode(true));
daftar.onclick = e => {
    if (e.target.closest('.hapus') && daftar.children.length > 1) e.target.closest('.baris').remove();
};
</script>
@endpush
