<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        $anggotas = Anggota::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                ->orWhere('jk', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
        })
            ->orderBy('nama', 'asc')
            ->paginate(25);
        $anggotas->getCollection()->transform(function ($anggota) {
            $anggota->is_used = $anggota->peminjaman()->exists();
            return $anggota;
        });

        return view('pages.anggota.index', compact('anggotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.anggota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:anggotas,email',
            'jk' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            // Create user record
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make('perpustakaan123'),
                'role' => 'Anggota'
            ]);

            // Create anggota record
            Anggota::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'jk' => $request->jk,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'status' => 'Aktif'
            ]);

            DB::commit();

            return redirect()->route('anggota.index')
                ->with('success', 'Anggota berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal menambahkan anggota. Silakan coba lagi.')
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
        $anggota = Anggota::findOrFail($id);
        return view('pages.anggota.edit', compact('anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $anggota->user_id . '|unique:anggotas,email,' . $id,
            'jk' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'nullable|string',
            'status' => 'required|in:Aktif,Tidak Aktif'
        ]);

        try {
            DB::beginTransaction();

            // Update user record
            $user = User::findOrFail($anggota->user_id);
            $user->update([
                'name' => $request->nama,
                'email' => $request->email
            ]);

            // Update anggota record
            $anggota->update([
                'nama' => $request->nama,
                'jk' => $request->jk,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'status' => $request->status
            ]);

            DB::commit();

            return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data anggota. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        // Check if anggota is being used in any peminjaman
        if ($anggota->peminjaman()->exists()) {
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena sudah digunakan dalam data peminjaman.');
        }

        try {
            DB::beginTransaction();

            // Delete associated user record
            $user = User::findOrFail($anggota->user_id);
            $user->delete();

            // Delete anggota record
            $anggota->delete();

            DB::commit();

            return redirect()->route('anggota.index')
                ->with('success', 'Anggota berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('anggota.index')
                ->with('error', 'Gagal menghapus anggota. Silakan coba lagi.');
        }
    }
}
