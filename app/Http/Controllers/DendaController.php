<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DendaTerlambat;
use App\Models\KebijakanDenda;
use App\Models\PeminjamanDetail;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class DendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');
        $status = request('status');
        
        $peminjaman = Peminjaman::with('anggota')
            ->where('tanggal_jatuh_tempo', '<', now()->format('Y-m-d'))
            ->when($search, function($query, $search) {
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
            })
            ->latest()
            ->paginate(25);
            
        return view('pages.denda.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // This method is not used for payment form
        return redirect()->route('denda.index');
    }

    /**
     * Show the payment form for a specific peminjaman.
     */
    public function pembayaran($peminjaman_id)
    {
        $peminjaman = Peminjaman::with('anggota')->findOrFail($peminjaman_id);
        $kebijakanDendas = KebijakanDenda::where('status', 'Aktif')->orderBy('keterangan', 'asc')->get();
        return view('pages.denda.pembayaran', compact('peminjaman', 'kebijakanDendas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'kebijakan_denda_id' => 'required|exists:kebijakan_dendas,id',
            'denda_per_hari' => 'required|integer|min:0',
            'jml_hari_terlambat' => 'required|integer|min:0',
            'total_denda' => 'required|integer|min:0',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|integer|min:0',
            'kembalian' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create denda record
            DendaTerlambat::create($request->all());

            // Get peminjaman with details
            $peminjaman = Peminjaman::with('details.buku')->findOrFail($request->peminjaman_id);

            // Update peminjaman status to "Dikembalikan"
            $peminjaman->update([
                'tanggal_kembali' => now(),
                'status_peminjaman' => 'Dikembalikan'
            ]);

            // Update book quantities for each borrowed book
            foreach ($peminjaman->details as $detail) {
                $buku = $detail->buku;
                if ($buku) {
                    // Increase available quantity
                    $buku->increment('jml_tersedia', $detail->jumlah);
                    // Decrease borrowed quantity
                    $buku->decrement('jml_dipinjam', $detail->jumlah);
                }
            }

            DB::commit();

            return redirect()->route('denda.index')
                ->with('success', 'Pembayaran denda berhasil disimpan dan buku telah dikembalikan.');

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses pembayaran denda. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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

            return redirect()->route('denda.index')->with('success', 'Data peminjaman berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('denda.index')->with('error', 'Terjadi kesalahan saat menghapus data peminjaman.');
        }
    }
}
