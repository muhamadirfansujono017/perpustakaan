<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KebijakanDenda;

class KebijakanDendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kebijakanDendas = KebijakanDenda::orderBy('keterangan', 'asc')->paginate(25);
        
        // Load usage information for each kebijakan
        $kebijakanDendas->getCollection()->transform(function ($kebijakan) {
            $kebijakan->is_used = $kebijakan->dendaTerlambats()->exists();
            return $kebijakan;
        });
        
        return view('pages.denda.kebijakan', compact('kebijakanDendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'denda_per_hari' => 'required|integer|min:0',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        KebijakanDenda::create($request->all());

        return redirect()->route('kebijakan_denda.index')
            ->with('success', 'Kebijakan denda berhasil ditambahkan.');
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
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'denda_per_hari' => 'required|integer|min:0',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $kebijakan = KebijakanDenda::findOrFail($id);
        $kebijakan->update($request->all());

        return redirect()->route('kebijakan_denda.index')
            ->with('success', 'Kebijakan denda berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kebijakan = KebijakanDenda::findOrFail($id);
        
        // Check if kebijakan is being used in any denda_terlambats
        if ($kebijakan->dendaTerlambats()->exists()) {
            return redirect()->route('kebijakan_denda.index')
                ->with('error', 'Kebijakan denda tidak dapat dihapus karena sudah digunakan dalam data denda terlambat.');
        }
        
        $kebijakan->delete();

        return redirect()->route('kebijakan_denda.index')
            ->with('success', 'Kebijakan denda berhasil dihapus.');
    }
}
