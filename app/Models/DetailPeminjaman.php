<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';
    protected $guarded = [];

    public function buku() { return $this->belongsTo(Buku::class); }
}
