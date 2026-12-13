@extends('layout')
@section('judul', "Data $judul")
@section('isi')
<div class="d-flex flex-wrap gap-2 mb-3">
    <h3 class="me-auto">Data {{ $judul }}</h3>
    <a class="btn btn-primary" href="{{ route('master.create', $modul) }}">Tambah {{ $judul }}</a>
</div>
<input class="form-control mb-3" id="cari" placeholder="Cari data" aria-label="Cari data">
<div class="card table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr>
        @foreach ($kolom as $nama => $k) @if ($k[1] !== 'password') <th>{{ $k[0] }}</th> @endif @endforeach
        <th>Aksi</th>
    </tr></thead>
    <tbody>
    @forelse ($data as $item)
        <tr>
            @foreach ($kolom as $nama => $k)
                @if ($k[1] !== 'password') <td>{{ isset($k[3]) ? ($k[3][$item->$nama] ?? '-') : $item->$nama }}</td> @endif
            @endforeach
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('master.edit', [$modul, $item->id]) }}">Edit</a>
                <form class="d-inline" method="post" action="{{ route('master.destroy', [$modul, $item->id]) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="{{ count($kolom) + 1 }}" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div>
@endsection
@push('script')
<script>
document.getElementById('cari').oninput = e => document.querySelectorAll('tbody tr').forEach(
    tr => tr.hidden = !tr.textContent.toLowerCase().includes(e.target.value.toLowerCase()));
</script>
@endpush
