@extends('layout')
@section('judul', 'Profil Pengguna')
@section('isi')
<h3>Profil Pengguna</h3>
<form method="post" action="{{ route('profil') }}" class="card card-body" style="max-width:500px">
    @csrf @method('PUT')
    <label class="form-label">Nama</label>
    <input class="form-control mb-2" name="name" value="{{ old('name', auth()->user()->name) }}" required>
    <label class="form-label">Email</label>
    <input type="email" class="form-control mb-2" name="email" value="{{ old('email', auth()->user()->email) }}" required>
    <label class="form-label">Kata Sandi Baru (kosongkan jika tidak diganti)</label>
    <input type="password" class="form-control mb-2" name="password">
    <label class="form-label">Ulangi Kata Sandi Baru</label>
    <input type="password" class="form-control mb-3" name="password_confirmation">
    <button class="btn btn-primary">Simpan Profil</button>
</form>
@endsection
