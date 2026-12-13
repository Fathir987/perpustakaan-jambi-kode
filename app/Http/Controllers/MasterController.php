<?php
namespace App\Http\Controllers;

use App\Models\{Anggota, Buku, Kategori, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterController extends Controller
{
    // Pengaturan tiap modul. Format kolom: nama => [label, tipe input, aturan validasi, pilihan]
    private function atur(string $modul, $id = null): array
    {
        abort_if($modul === 'pengguna' && auth()->user()->role !== 'admin', 403, 'Khusus admin.');
        $unik = fn ($tabel, $kolom) => Rule::unique($tabel, $kolom)->ignore($id);

        return match ($modul) {
            'buku' => [Buku::class, 'Buku', [
                'kode_buku' => ['Kode Buku', 'text', ['required', 'max:20', $unik('buku', 'kode_buku')]],
                'judul' => ['Judul', 'text', ['required', 'max:255']],
                'penulis' => ['Penulis', 'text', ['required', 'max:255']],
                'penerbit' => ['Penerbit', 'text', ['required', 'max:255']],
                'tahun_terbit' => ['Tahun Terbit', 'number', ['required', 'integer', 'min:1900', 'max:'.date('Y')]],
                'kategori_id' => ['Kategori', 'select', ['required', 'exists:kategori,id'], Kategori::orderBy('nama_kategori')->pluck('nama_kategori', 'id')->all()],
                'stok' => ['Stok Tersedia', 'number', ['required', 'integer', 'min:0']],
                'lokasi_rak' => ['Lokasi Rak', 'text', ['required', 'max:30']],
            ]],
            'kategori' => [Kategori::class, 'Kategori', [
                'nama_kategori' => ['Nama Kategori', 'text', ['required', 'max:255', $unik('kategori', 'nama_kategori')]],
                'deskripsi' => ['Deskripsi', 'text', ['nullable', 'max:255']],
            ]],
            'anggota' => [Anggota::class, 'Anggota', [
                'kode_anggota' => ['Kode Anggota', 'text', ['required', 'max:20', $unik('anggota', 'kode_anggota')]],
                'nama' => ['Nama', 'text', ['required', 'max:255']],
                'jenis_kelamin' => ['Jenis Kelamin', 'select', ['required', 'in:Laki-laki,Perempuan'], ['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']],
                'alamat' => ['Alamat', 'text', ['required', 'max:255']],
                'no_telepon' => ['No. Telepon', 'text', ['required', 'max:20']],
                'email' => ['Email', 'email', ['required', 'email', $unik('anggota', 'email')]],
            ]],
            'pengguna' => [User::class, 'Pengguna', [
                'name' => ['Nama', 'text', ['required', 'max:255']],
                'email' => ['Email', 'email', ['required', 'email', $unik('users', 'email')]],
                'role' => ['Peran', 'select', ['required', 'in:admin,petugas'], ['admin' => 'Admin', 'petugas' => 'Petugas']],
                'password' => ['Kata Sandi', 'password', [$id ? 'nullable' : 'required', 'min:8']],
            ]],
        };
    }

    public function index(string $modul)
    {
        [$model, $judul, $kolom] = $this->atur($modul);
        $data = $model::latest('id')->get();
        return view('master.index', compact('modul', 'judul', 'kolom', 'data'));
    }

    public function form(string $modul, $id = null)
    {
        [$model, $judul, $kolom] = $this->atur($modul, $id);
        $item = $id ? $model::findOrFail($id) : new $model;
        return view('master.form', compact('modul', 'judul', 'kolom', 'item'));
    }

    public function simpan(Request $request, string $modul, $id = null)
    {
        [$model, $judul, $kolom] = $this->atur($modul, $id);
        $data = $request->validate(
            array_map(fn ($k) => $k[2], $kolom), [], array_map(fn ($k) => $k[0], $kolom)
        );
        $item = $id ? $model::findOrFail($id) : new $model;
        if ($modul === 'pengguna') {
            if (empty($data['password'])) unset($data['password']);
            if ($item->id === auth()->id()) unset($data['role']);
        }
        $item->fill($data)->save();
        return redirect()->route('master.index', $modul)->with('sukses', "$judul berhasil disimpan.");
    }

    public function hapus(string $modul, $id)
    {
        [$model, $judul] = $this->atur($modul);
        if ($modul === 'pengguna' && (int) $id === auth()->id()) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun sendiri.');
        }
        try {
            $model::findOrFail($id)->delete();
        } catch (QueryException $e) {
            return back()->with('gagal', "$judul tidak bisa dihapus karena masih dipakai data lain.");
        }
        return back()->with('sukses', "$judul berhasil dihapus.");
    }
}
