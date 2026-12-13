<?php
namespace Database\Seeders;

use App\Models\{Anggota, Buku, Kategori, Peminjaman, Pengembalian, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'petugas'] as $role) {
            User::create(['name' => ucfirst($role), 'email' => "$role@perpus.test", 'password' => 'password123', 'role' => $role]);
        }
        foreach (['Fiksi', 'Teknologi', 'Sejarah', 'Pendidikan'] as $nama) {
            Kategori::create(['nama_kategori' => $nama, 'deskripsi' => "Buku kategori $nama"]);
        }
        foreach (['Andi Saputra', 'Siti Aminah', 'Budi Santoso', 'Dewi Lestari', 'Rizki Ramadhan'] as $i => $nama) {
            Anggota::create([
                'kode_anggota' => 'AGT-00'.($i + 1), 'nama' => $nama,
                'jenis_kelamin' => in_array($i, [1, 3]) ? 'Perempuan' : 'Laki-laki',
                'alamat' => 'Kota Jambi', 'no_telepon' => '08120000000'.$i, 'email' => "anggota$i@contoh.test",
            ]);
        }
        $judul = [
            ['Laskar Pelangi', 'Andrea Hirata', 1], ['Bumi', 'Tere Liye', 1], ['Negeri 5 Menara', 'A. Fuadi', 1],
            ['Dasar Pemrograman PHP', 'Tim Contoh', 2], ['Belajar Basis Data', 'Tim Contoh', 2], ['Jaringan Komputer', 'Tim Contoh', 2],
            ['Sejarah Jambi', 'Tim Contoh', 3], ['Sejarah Indonesia', 'Tim Contoh', 3],
            ['Metode Belajar Efektif', 'Tim Contoh', 4], ['Bahasa Indonesia', 'Tim Contoh', 4],
        ];
        foreach ($judul as $i => [$j, $penulis, $kategori]) {
            Buku::create([
                'kode_buku' => 'BK-'.str_pad($i + 1, 3, '0', STR_PAD_LEFT), 'judul' => $j, 'penulis' => $penulis,
                'penerbit' => 'Penerbit Contoh', 'tahun_terbit' => 2020, 'kategori_id' => $kategori,
                'stok' => 5, 'lokasi_rak' => 'Rak '.$kategori,
            ]);
        }
        // [hari sejak pinjam, sudah kembali?]
        foreach ([[2, false], [12, false], [15, true]] as $i => [$lalu, $selesai]) {
            $p = Peminjaman::create([
                'kode_peminjaman' => 'PJM-0000'.($i + 1), 'anggota_id' => $i + 1, 'user_id' => 2,
                'tanggal_pinjam' => now()->subDays($lalu)->toDateString(),
                'tanggal_jatuh_tempo' => now()->subDays($lalu - 7)->toDateString(),
                'status' => $selesai ? 'selesai' : 'dipinjam',
            ]);
            $p->detail()->create(['buku_id' => $i + 1, 'jumlah' => 1]);
            if (! $selesai) {
                Buku::whereKey($i + 1)->decrement('stok');
                continue;
            }
            $tanggal = now()->subDays(5)->toDateString();
            Pengembalian::create([
                'kode_pengembalian' => 'KMB-0000'.($i + 1), 'peminjaman_id' => $p->id, 'user_id' => 2,
                'tanggal_kembali' => $tanggal, 'kondisi_buku' => 'Baik', 'denda' => $p->hitungDenda($tanggal),
            ]);
        }
    }
}
