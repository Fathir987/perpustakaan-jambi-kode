<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $guarded = [];

    protected $casts = ['tanggal_kembali' => 'date'];
    public function peminjaman() { return $this->belongsTo(Peminjaman::class); }
    public function user() { return $this->belongsTo(User::class); }
}
