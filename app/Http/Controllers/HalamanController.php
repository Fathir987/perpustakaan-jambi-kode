<?php
namespace App\Http\Controllers;

use App\Models\{Anggota, Buku, Kategori, Peminjaman, Pengembalian};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HalamanController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'kartu' => [
                ['Total Judul Buku', Buku::count(), 'book'],
                ['Total Anggota', Anggota::count(), 'people'],
                ['Total Kategori', Kategori::count(), 'tags'],
                ['Peminjaman Aktif', Peminjaman::where('status', 'dipinjam')->count(), 'journal-arrow-up'],
                ['Total Pengembalian', Pengembalian::count(), 'journal-check'],
            ],
            'data' => Peminjaman::with('anggota', 'detail')->latest('id')->take(5)->get(),
        ]);
    }

    public function laporan(Request $request)
    {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $dari = $request->dari ?: now()->subDays(30)->toDateString();
        $sampai = $request->sampai ?: now()->toDateString();
        $pinjam = Peminjaman::with('anggota', 'detail.buku')
            ->whereBetween('tanggal_pinjam', [$dari, $sampai])->orderBy('tanggal_pinjam')->get();
        $kembali = Pengembalian::with('peminjaman.anggota')
            ->whereBetween('tanggal_kembali', [$dari, $sampai])->orderBy('tanggal_kembali')->get();
        return view('laporan', compact('dari', 'sampai', 'pinjam', 'kembali'));
    }

    public function profil() { return view('profil'); }

    public function simpanProfil(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|min:8|confirmed',
        ]);
        if (empty($data['password'])) unset($data['password']);
        $user->update($data);
        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }
}
