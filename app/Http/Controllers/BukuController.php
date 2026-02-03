<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\KategoriBuku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');
        
        $bukus = Buku::when($search, function($query, $search) {
                return $query->where('judul', 'like', "%{$search}%")
                           ->orWhere('pengarang', 'like', "%{$search}%")
                           ->orWhere('penerbit', 'like', "%{$search}%");
            })
            ->orderBy('judul', 'asc')
            ->paginate(25);
        
        // Load usage information for each buku
        $bukus->getCollection()->transform(function ($buku) {
            $buku->is_used = $buku->peminjamanDetails()->exists();
            return $buku;
        });
            
        return view('pages.buku.index', compact('bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = KategoriBuku::orderBy('nama_kategori', 'asc')->get();
        return view('pages.buku.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_bukus,id',
            'judul' => 'required|string|max:255|unique:bukus,judul',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|string|max:4',
            'jml_buku' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string'
        ]);

        Buku::create([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'jml_buku' => $request->jml_buku,
            'jml_tersedia' => $request->jml_buku, // Sesuai ketentuan
            'jml_dipinjam' => 0, // Sesuai ketentuan
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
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
        $buku = Buku::findOrFail($id);
        $kategori = KategoriBuku::orderBy('nama_kategori', 'asc')->get();
        return view('pages.buku.edit', compact('buku', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);
        
        $request->validate([
            'kategori_id' => 'required|exists:kategori_bukus,id',
            'judul' => 'required|string|max:255|unique:bukus,judul,' . $id,
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|string|max:4',
            'jml_buku' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string'
        ]);

        // Calculate the difference in book quantity
        $oldJmlBuku = $buku->jml_buku;
        $newJmlBuku = $request->jml_buku;
        $difference = $newJmlBuku - $oldJmlBuku;

        // Update book data
        $buku->update([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'jml_buku' => $newJmlBuku,
            'deskripsi' => $request->deskripsi,
            'jml_tersedia' => $buku->jml_tersedia + $difference, // Adjust available books
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Update the stock quantity for the specified resource.
     */
    public function updateStok(Request $request, Buku $buku)
    {
        $request->validate([
            'jml_buku' => ['required', 'integer', 'min:' . $buku->jml_dipinjam],
        ]);

        $newJmlBuku = (int) $request->jml_buku;
        $jmlDipinjam = $buku->jml_dipinjam;
        $newJmlTersedia = $newJmlBuku - $jmlDipinjam;

        $buku->update([
            'jml_buku' => $newJmlBuku,
            'jml_tersedia' => $newJmlTersedia,
        ]);

        return redirect()->route('buku.index')->with('success', 'Stok buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        
        // Check if buku is being used in any peminjaman details
        if ($buku->peminjamanDetails()->exists()) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak dapat dihapus karena sudah digunakan dalam data peminjaman.');
        }
        
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
