@extends('layout')
@section('judul', ($item->exists ? 'Edit ' : 'Tambah ').$judul)
@section('isi')
<h3>{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $judul }}</h3>
<form method="post" class="card card-body" style="max-width:700px"
      action="{{ $item->exists ? route('master.update', [$modul, $item->id]) : route('master.store', $modul) }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    @foreach ($kolom as $nama => $k)
        <label class="form-label" for="{{ $nama }}">{{ $k[0] }}</label>
        @if ($k[1] === 'select')
            <select class="form-select mb-3" name="{{ $nama }}" id="{{ $nama }}">
                <option value="">Pilih</option>
                @foreach ($k[3] as $nilai => $label)<option value="{{ $nilai }}" @selected(old($nama, $item->$nama) == $nilai)>{{ $label }}</option>@endforeach
            </select>
        @else
            <input class="form-control mb-3" type="{{ $k[1] }}" name="{{ $nama }}" id="{{ $nama }}" value="{{ $k[1] === 'password' ? '' : old($nama, $item->$nama) }}">
        @endif
    @endforeach
    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-outline-secondary" href="{{ route('master.index', $modul) }}">Batal</a>
    </div>
</form>
@endsection
