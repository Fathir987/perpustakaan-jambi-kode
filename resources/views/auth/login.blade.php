@extends('layout')
@section('judul', 'Masuk')
@section('isi')
<div class="card mx-auto mt-5" style="max-width:400px"><div class="card-body p-4">
    <h4 class="angka text-center mb-4"><i class="bi bi-book-half"></i> Web Perpustakaan Jambi</h4>
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        <label class="form-label" for="password">Kata Sandi</label>
        <input class="form-control mb-4" type="password" id="password" name="password" required>
        <button class="btn btn-primary w-100">Masuk</button>
    </form>
</div></div>
@endsection
