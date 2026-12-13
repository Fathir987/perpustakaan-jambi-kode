<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->enum('role', ['admin', 'petugas'])->default('petugas');
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('anggota', function (Blueprint $t) {
            $t->id();
            $t->string('kode_anggota', 20)->unique();
            $t->string('nama');
            $t->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $t->string('alamat');
            $t->string('no_telepon', 20);
            $t->string('email')->unique();
            $t->timestamps();
        });
        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kategori')->unique();
            $t->string('deskripsi')->nullable();
            $t->timestamps();
        });
        Schema::create('buku', function (Blueprint $t) {
            $t->id();
            $t->string('kode_buku', 20)->unique();
            $t->string('judul');
            $t->string('penulis');
            $t->string('penerbit');
            $t->unsignedSmallInteger('tahun_terbit');
            $t->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $t->unsignedInteger('stok')->default(0);
            $t->string('lokasi_rak', 30);
            $t->timestamps();
        });
        Schema::create('peminjaman', function (Blueprint $t) {
            $t->id();
            $t->string('kode_peminjaman', 30)->unique();
            $t->foreignId('anggota_id')->constrained('anggota')->restrictOnDelete();
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->date('tanggal_pinjam');
            $t->date('tanggal_jatuh_tempo');
            $t->enum('status', ['dipinjam', 'selesai'])->default('dipinjam');
            $t->timestamps();
        });
        Schema::create('detail_peminjaman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $t->foreignId('buku_id')->constrained('buku')->restrictOnDelete();
            $t->unsignedInteger('jumlah');
            $t->timestamps();
        });
        Schema::create('pengembalian', function (Blueprint $t) {
            $t->id();
            $t->string('kode_pengembalian', 30)->unique();
            $t->foreignId('peminjaman_id')->unique()->constrained('peminjaman')->restrictOnDelete();
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->date('tanggal_kembali');
            $t->enum('kondisi_buku', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
            $t->unsignedBigInteger('denda')->default(0);
            $t->string('catatan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['pengembalian', 'detail_peminjaman', 'peminjaman', 'buku', 'kategori', 'anggota', 'users'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
