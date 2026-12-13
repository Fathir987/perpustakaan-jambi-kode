<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $guarded = [];

    public const TARIF_DENDA = 2000;
    protected $casts = ['tanggal_pinjam' => 'date', 'tanggal_jatuh_tempo' => 'date'];

    public function anggota() { return $this->belongsTo(Anggota::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function detail() { return $this->hasMany(DetailPeminjaman::class); }
    public function pengembalian() { return $this->hasOne(Pengembalian::class); }

    // Denda = hari terlambat x jumlah buku x Rp2.000
    public function hitungDenda(string $tanggal): int
    {
        $hari = (int) $this->tanggal_jatuh_tempo->diffInDays(\Illuminate\Support\Carbon::parse($tanggal)->startOfDay(), false);
        return max(0, $hari) * (int) $this->detail->sum('jumlah') * self::TARIF_DENDA;
    }
}
