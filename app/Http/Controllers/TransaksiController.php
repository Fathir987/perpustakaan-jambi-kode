<?php
namespace App\Http\Controllers;

use App\Models\{Anggota, Buku, Peminjaman, Pengembalian};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $data = Peminjaman::with('anggota', 'detail')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')->get();
        return view('peminjaman.index', compact('data'));
    }

    public function create()
    {
        return view('peminjaman.create', [
            'anggota' => Anggota::orderBy('nama')->get(),
            'buku' => Buku::where('stok', '>', 0)->orderBy('judul')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal_pinjam' => 'required|date|before_or_equal:today',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'buku_id' => 'required|array|min:1',
            'buku_id.*' => 'required|distinct|exists:buku,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        // Jika ada satu buku gagal, seluruh transaksi dibatalkan
        $peminjaman = DB::transaction(function () use ($data) {
            $p = Peminjaman::create([
                'kode_peminjaman' => uniqid('TMP'),
                'anggota_id' => $data['anggota_id'],
                'user_id' => auth()->id(),
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
            ]);
            $p->update(['kode_peminjaman' => 'PJM-'.str_pad($p->id, 5, '0', STR_PAD_LEFT)]);

            foreach ($data['buku_id'] as $i => $bukuId) {
                $buku = Buku::lockForUpdate()->findOrFail($bukuId);
                $jumlah = (int) ($data['jumlah'][$i] ?? 0);
                if ($jumlah < 1 || $buku->stok < $jumlah) {
                    throw ValidationException::withMessages(['jumlah' => "Stok \"{$buku->judul}\" tidak cukup (tersisa {$buku->stok})."]);
                }
                $buku->decrement('stok', $jumlah);
                $p->detail()->create(['buku_id' => $buku->id, 'jumlah' => $jumlah]);
            }
            return $p;
        });

        return redirect()->route('peminjaman.show', $peminjaman)->with('sukses', 'Peminjaman berhasil disimpan.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load('anggota', 'user', 'detail.buku', 'pengembalian.user');
        return view('peminjaman.show', ['p' => $peminjaman]);
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'tanggal_kembali' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.$peminjaman->tanggal_pinjam->toDateString()],
            'kondisi_buku' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'catatan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($data, $peminjaman) {
            $p = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);
            if ($p->status !== 'dipinjam') {
                throw ValidationException::withMessages(['tanggal_kembali' => 'Buku ini sudah dikembalikan.']);
            }
            $kembali = Pengembalian::create($data + [
                'kode_pengembalian' => 'KMB-'.str_pad($p->id, 5, '0', STR_PAD_LEFT),
                'peminjaman_id' => $p->id,
                'user_id' => auth()->id(),
                'denda' => $p->hitungDenda($data['tanggal_kembali']),
            ]);
            foreach ($p->detail as $d) {
                Buku::whereKey($d->buku_id)->increment('stok', $d->jumlah);
            }
            $p->update(['status' => 'selesai']);
        });

        return back()->with('sukses', 'Pengembalian berhasil disimpan.');
    }

    public function pengembalian()
    {
        $data = Pengembalian::with('peminjaman.anggota')->latest('id')->get();
        return view('pengembalian', compact('data'));
    }
}
