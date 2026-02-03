<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        [$peminjaman] = $this->getFilteredPeminjaman($request);
        $dendaTerlambats = $this->getFilteredDenda($request);
        [$bukuPopuler] = $this->getPopularBooks($request);

        return view('pages.laporan.index', compact(
            'peminjaman',
            'dendaTerlambats',
            'bukuPopuler'
        ));
    }

    public function exportPdf(Request $request)
    {
        $type = $request->input('type');
        $generatedAt = Carbon::now();

        switch ($type) {
            case 'peminjaman':
                [$peminjaman, $hasFilter] = $this->getFilteredPeminjaman($request);

                if (!$hasFilter) {
                    return back()->with('error', 'Silakan terapkan filter sebelum mencetak laporan peminjaman.');
                }

                $pdf = $this->makePdf(
                    'Laporan Peminjaman',
                    'peminjaman',
                    $peminjaman,
                    [
                        'Tanggal Pinjam Awal' => $this->formatDate($request->input('tanggal_mulai')),
                        'Tanggal Pinjam Akhir' => $this->formatDate($request->input('tanggal_selesai')),
                        'Status' => $request->input('status_peminjaman')
                    ],
                    [
                        'has_filter' => $hasFilter
                    ],
                    $generatedAt
                );

                return $pdf->stream('laporan-peminjaman.pdf', ['Attachment' => false]);

            case 'denda':
                $dendaTerlambats = $this->getFilteredDenda($request);

                $pdf = $this->makePdf(
                    'Laporan Denda Keterlambatan',
                    'denda',
                    $dendaTerlambats,
                    [
                        'Tanggal Awal Jatuh Tempo' => $this->formatDate($request->input('denda_tanggal_mulai')),
                        'Tanggal Akhir Jatuh Tempo' => $this->formatDate($request->input('denda_tanggal_selesai')),
                        'Status' => $request->input('denda_status')
                    ],
                    [],
                    $generatedAt
                );

                return $pdf->stream('laporan-denda.pdf', ['Attachment' => false]);

            case 'buku_populer':
                [$bukuPopuler, $topBuku] = $this->getPopularBooks($request);

                $pdf = $this->makePdf(
                    'Laporan Buku Populer',
                    'buku_populer',
                    $bukuPopuler,
                    [
                        'Jumlah Buku' => $topBuku
                    ],
                    [
                        'top_buku' => $topBuku
                    ],
                    $generatedAt
                );

                return $pdf->stream('laporan-buku-populer.pdf', ['Attachment' => false]);

            default:
                abort(404, 'Jenis laporan tidak ditemukan');
        }
    }

    private function getFilteredPeminjaman(Request $request): array
    {
        $query = Peminjaman::with(['anggota', 'details.buku']);
        $hasFilter = false;

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->input('tanggal_mulai'));
            $hasFilter = true;
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->input('tanggal_selesai'));
            $hasFilter = true;
        }

        if ($request->filled('status_peminjaman')) {
            $query->where('status_peminjaman', $request->input('status_peminjaman'));
            $hasFilter = true;
        }

        if (!$hasFilter) {
            return [collect(), false];
        }

        return [$query->orderBy('tanggal_pinjam', 'desc')->get(), true];
    }

    private function getFilteredDenda(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'details.buku', 'dendaTerlambat'])
            ->whereDate('tanggal_jatuh_tempo', '<', now());

        if ($request->filled('denda_tanggal_mulai')) {
            $query->whereDate('tanggal_jatuh_tempo', '>=', $request->input('denda_tanggal_mulai'));
        }

        if ($request->filled('denda_tanggal_selesai')) {
            $query->whereDate('tanggal_jatuh_tempo', '<=', $request->input('denda_tanggal_selesai'));
        }

        $peminjamanTerlambat = $query->orderBy('tanggal_jatuh_tempo', 'asc')->get();

        $dendaTerlambats = $peminjamanTerlambat->map(function ($peminjaman) {
            $dendaExist = $peminjaman->dendaTerlambat;

            if ($dendaExist) {
                return (object) [
                    'id' => $dendaExist->id,
                    'peminjaman' => $peminjaman,
                    'jml_hari_terlambat' => $dendaExist->jml_hari_terlambat,
                    'denda_per_hari' => $dendaExist->denda_per_hari,
                    'total_denda' => $dendaExist->total_denda,
                    'tanggal_bayar' => $dendaExist->tanggal_bayar,
                    'status' => $dendaExist->tanggal_bayar ? 'Sudah Bayar' : 'Belum Bayar'
                ];
            }

            return (object) [
                'id' => $peminjaman->id,
                'peminjaman' => $peminjaman,
                'jml_hari_terlambat' => (int) Carbon::parse($peminjaman->tanggal_jatuh_tempo)->diffInDays(Carbon::now()),
                'denda_per_hari' => '-',
                'total_denda' => '-',
                'tanggal_bayar' => '-',
                'status' => 'Belum Bayar'
            ];
        });

        if ($request->filled('denda_status')) {
            $dendaTerlambats = $dendaTerlambats
                ->filter(fn ($denda) => $denda->status === $request->input('denda_status'))
                ->values();
        }

        return $dendaTerlambats->values();
    }

    private function getPopularBooks(Request $request): array
    {
        $topBuku = (int) $request->input('top_buku', 10);
        $topBuku = $topBuku > 0 ? $topBuku : 10;

        $query = Buku::withCount(['peminjamanDetails' => function ($query) {
            $query->whereHas('peminjaman', function ($q) {
                $q->where('status_peminjaman', 'Dikembalikan');
            });
        }])->orderBy('peminjaman_details_count', 'desc');

        $bukuPopuler = $query->limit($topBuku)->get();

        return [$bukuPopuler, $topBuku];
    }

    private function makePdf(string $title, string $type, $data, array $filters, array $meta, Carbon $generatedAt)
    {
        $view = "pages.laporan.pdf.$type";

        if (!view()->exists($view)) {
            abort(404, 'Template PDF tidak ditemukan');
        }

        $pdf = Pdf::loadView($view, [
            'title' => $title,
            'type' => $type,
            'data' => $data,
            'filters' => $filters,
            'meta' => $meta,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        return $pdf;
    }

    private function formatDate(?string $date): ?string
    {
        return $date ? Carbon::parse($date)->format('d/m/Y') : null;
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
        //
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
        //
    }
}
