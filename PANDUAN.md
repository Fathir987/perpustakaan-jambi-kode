# Panduan Menjalankan Web Perpustakaan Jambi

Syarat: Langkah 1 selesai (proyek Laravel ada, database dibuat, .env dan zona waktu diatur).

1. Hapus SEMUA file di `perpustakaan-jambi/database/migrations`.
2. Salin folder app, database, lang, public, resources, dan routes dari paket ini ke
   `C:\laragon\www\perpustakaan-jambi`. Pilih "Replace / Timpa" jika ditanya.
3. Di terminal, dalam folder proyek:

       php artisan optimize:clear
       php artisan migrate:fresh --seed
       php artisan serve

   Peringatan: migrate:fresh menghapus seluruh isi database.
4. Buka http://127.0.0.1:8000 (perlu internet untuk Bootstrap dan ikon).

## Akun demo
- Admin   : admin@perpus.test / password123
- Petugas : petugas@perpus.test / password123

## Fungsi folder dan file
- database/migrations : membuat 7 tabel beserta foreign key
- database/seeders    : data contoh
- app/Models          : mewakili tabel dan relasinya
- routes/web.php      : daftar alamat halaman
- AuthController      : login dan logout
- MasterController    : tambah, ubah, hapus buku, kategori, anggota, pengguna
- TransaksiController : peminjaman, pengembalian, stok, denda
- HalamanController   : dashboard, laporan, profil
- resources/views     : tampilan Blade
- public/css/app.css  : warna dan tata letak
- lang/id             : pesan validasi Bahasa Indonesia

## Pengujian
1. Login admin, menu Pengguna terlihat. Login petugas, menu itu tidak ada.
2. Tambah, edit, hapus satu kategori.
3. Pinjam 2 judul buku: stok keduanya berkurang.
4. Pinjam melebihi stok: ditolak, stok tidak berubah.
5. Buka PJM-00002 (terlambat 5 hari): denda Rp10.000. Simpan pengembalian: stok bertambah, status Selesai, formulir hilang.
6. Buka Laporan, login sebagai admin lalu klik Cetak Laporan.
