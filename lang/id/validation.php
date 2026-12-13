<?php
return [
    'required' => ':attribute wajib diisi.',
    'unique' => ':attribute sudah dipakai.',
    'email' => ':attribute harus berupa email yang benar.',
    'integer' => ':attribute harus berupa angka bulat.',
    'date' => ':attribute harus berupa tanggal.',
    'array' => ':attribute tidak valid.',
    'in' => ':attribute tidak valid.',
    'exists' => ':attribute tidak ditemukan.',
    'distinct' => 'Buku yang sama tidak boleh dipilih dua kali.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'after_or_equal' => ':attribute terlalu awal.',
    'before_or_equal' => ':attribute tidak boleh melewati hari ini.',
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.', 'array' => ':attribute minimal :min.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.'],
    'attributes' => ['password' => 'kata sandi', 'name' => 'nama', 'anggota_id' => 'anggota', 'buku_id.*' => 'buku', 'jumlah.*' => 'jumlah'],
];
