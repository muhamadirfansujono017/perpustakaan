<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DendaTerlambat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');
        $status = request('status');
        
        $query = Peminjaman::with('anggota');
        
        // If user is Anggota, filter by their anggota_id
        if (Auth::user()->role === 'Anggota') {
            $anggota = \App\Models\Anggota::where('user_id', Auth::user()->id)->first();
            if ($anggota) {
                $query->where('anggota_id', $anggota->id);
            }
        }
        
        $query->when($search, function($query, $search) {
            return $query->whereHas('anggota', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
        ->when($status, function($query, $status) {
            if ($status === 'Dipinjam') {
                return $query->whereNull('tanggal_kembali');
            } elseif ($status === 'Dikembalikan') {
                return $query->whereNotNull('tanggal_kembali');
            }
        });
        
        $peminjaman = $query->latest()->paginate(25);
            
        return view('pages.peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $anggota = Anggota::orderBy('nama', 'asc')->get();
        $buku = Buku::where('jml_tersedia', '>', 0)->orderBy('judul', 'asc')->get();
        return view('pages.peminjaman.create', compact('anggota', 'buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // If user is Anggota, set anggota_id automatically and remove from validation
        if (Auth::user()->role === 'Anggota') {
            $anggota = Anggota::where('user_id', Auth::user()->id)->first();
            if (!$anggota) {
                return redirect()->route('peminjaman.index')->with('error', 'Data anggota tidak ditemukan!');
            }
            $anggotaId = $anggota->id;
            
            $request->validate([
                'tanggal_pinjam' => 'required|date',
                'lama_pinjam' => 'required|integer|min:1',
                'satuan' => 'required|in:hari,minggu,bulan',
                'buku_id' => 'required|array|min:1',
                'buku_id.*' => 'required|exists:bukus,id',
                'jumlah' => 'required|array|min:1',
                'jumlah.*' => 'required|integer|min:1'
            ]);
        } else {
            // For Admin, require anggota_id selection
            $request->validate([
                'anggota_id' => 'required|exists:anggotas,id',
                'tanggal_pinjam' => 'required|date',
                'lama_pinjam' => 'required|integer|min:1',
                'satuan' => 'required|in:hari,minggu,bulan',
                'buku_id' => 'required|array|min:1',
                'buku_id.*' => 'required|exists:bukus,id',
                'jumlah' => 'required|array|min:1',
                'jumlah.*' => 'required|integer|min:1'
            ]);
            $anggotaId = $request->anggota_id;
        }

        // Calculate total hari and jatuh tempo
        $tanggalPinjam = Carbon::parse($request->tanggal_pinjam);
        $totalHari = (int) $request->lama_pinjam;
        
        if ($request->satuan == 'minggu') {
            $totalHari *= 7;
        } elseif ($request->satuan == 'bulan') {
            $totalHari *= 30;
        }
        
        $tanggalJatuhTempo = $tanggalPinjam->copy()->addDays($totalHari);

        // Calculate jml_satuan
        $jmlSatuan = 1;
        if ($request->satuan == 'minggu') {
            $jmlSatuan = 7;
        } elseif ($request->satuan == 'bulan') {
            $jmlSatuan = 30;
        }

        // Create peminjaman header
        $peminjaman = Peminjaman::create([
            'anggota_id' => $anggotaId,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'lama_pinjam' => $request->lama_pinjam,
            'satuan' => $request->satuan,
            'total_hari' => $totalHari,
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
            'jml_satuan' => $jmlSatuan,
            'jml_pinjam_buku' => count($request->buku_id),
            'status_peminjaman' => 'Dipinjam'
        ]);

        // Create peminjaman details and update book stock
        foreach ($request->buku_id as $index => $bukuId) {
            $jumlah = $request->jumlah[$index];
            
            // Create detail
            PeminjamanDetail::create([
                'peminjaman_id' => $peminjaman->id,
                'buku_id' => $bukuId,
                'jumlah' => $jumlah,
            ]);

            // Update book stock
            $buku = Buku::findOrFail($bukuId);
            $buku->decrement('jml_tersedia', $jumlah);
            $buku->increment('jml_dipinjam', $jumlah);
        }

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['anggota', 'details.buku'])->findOrFail($id);
        $dendaTerlambat = DendaTerlambat::where('peminjaman_id', $peminjaman->id)->first();
        return view('pages.peminjaman.detail', compact('peminjaman', 'dendaTerlambat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Return the borrowed books.
     */
    public function returnBook(string $id)
    {
        $peminjaman = Peminjaman::with('details.buku')->findOrFail($id);
        
        // Check if already returned
        if ($peminjaman->tanggal_kembali) {
            return redirect()->route('peminjaman.index')->with('error', 'Peminjaman sudah dikembalikan!');
        }

        // Update peminjaman tanggal_kembali
        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status_peminjaman' => 'Dikembalikan'
        ]);

        // Update book stock for each detail
        foreach ($peminjaman->details as $detail) {
            $buku = $detail->buku;
            if ($buku) {
                $buku->increment('jml_tersedia', $detail->jumlah);
                $buku->decrement('jml_dipinjam', $detail->jumlah);
            }
        }

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $peminjaman = Peminjaman::with('details')->findOrFail($id);

            if ($peminjaman->status_peminjaman === 'Dipinjam') {
                foreach ($peminjaman->details as $detail) {
                    $buku = Buku::find($detail->buku_id);

                    if ($buku) {
                        $buku->increment('jml_tersedia', $detail->jumlah);

                        $decrementAmount = min($detail->jumlah, $buku->jml_dipinjam);
                        if ($decrementAmount > 0) {
                            $buku->decrement('jml_dipinjam', $decrementAmount);
                        }
                    }
                }
            }

            PeminjamanDetail::where('peminjaman_id', $peminjaman->id)->delete();

            DendaTerlambat::where('peminjaman_id', $peminjaman->id)->delete();

            $peminjaman->delete();

            DB::commit();

            return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('peminjaman.index')->with('error', 'Terjadi kesalahan saat menghapus data peminjaman.');
        }
    }
}
