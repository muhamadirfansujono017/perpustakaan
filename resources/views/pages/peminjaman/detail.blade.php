<title>Detail Peminjaman</title>
<x-app-layout>
    <x-slot name="header">
        <div class="flex gap-3 items-center">
            <a href="{{ url()->previous() }}" class="text-white font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Peminjaman') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informasi Peminjaman -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        Informasi Peminjaman
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                ID Peminjaman
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                #{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Anggota
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ $peminjaman->anggota->nama ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Tanggal Pinjam
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Lama Pinjam
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ $peminjaman->lama_pinjam }} {{ $peminjaman->satuan }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Jatuh Tempo
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Tanggal Kembali
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y') : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Status
                            </label>
                            <div class="mt-1">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $peminjaman->tanggal_kembali ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100' }}">
                                    {{ $peminjaman->tanggal_kembali ? 'Dikembalikan' : 'Dipinjam' }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Sisa Hari
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                @php
                                    $today = now()->startOfDay();
                                    $dueDate = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
                                    $sisaHari = $today->diffInDays($dueDate, false);
                                @endphp
                                @if ($sisaHari > 0)
                                    <span>{{ $sisaHari }} hari</span>
                                @elseif ($sisaHari == 0)
                                    <span>Hari ini</span>
                                @else
                                    <span>{{ abs($sisaHari) }} hari terlambat</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Jml. Judul Buku yang Dipinjam
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ $peminjaman->jml_pinjam_buku }} buku
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Buku yang Dipinjam -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        Buku yang Dipinjam
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        No
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Judul Buku
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Pengarang
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Kategori
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Jml. Dipinjam
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($peminjaman->details as $index => $detail)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $index + 1 }}.
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $detail->buku->judul ?? '-' }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $detail->buku->pengarang ?? '-' }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $detail->buku->kategori->nama_kategori ?? '-' }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $detail->jumlah }} Buku
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Tidak ada data buku yang dipinjam
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Keterangan Denda -->
            @if ($dendaTerlambat)
                <div class="bg-white mt-5 dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                            Keterangan Denda
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Denda Per Hari
                                </label>
                                <p class="text-sm text-gray-900 dark:text-gray-100">
                                    Rp {{ number_format($dendaTerlambat->denda_per_hari, 0, ',', '.') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Jumlah Hari Terlambat
                                </label>
                                <p class="text-sm text-gray-900 dark:text-gray-100">
                                    {{ $dendaTerlambat->jml_hari_terlambat }} hari
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Total Denda
                                </label>
                                <p class="text-sm text-gray-900 dark:text-gray-100">
                                    Rp {{ number_format($dendaTerlambat->total_denda, 0, ',', '.') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Tanggal Bayar
                                </label>
                                <p class="text-sm text-gray-900 dark:text-gray-100">
                                    {{ \Carbon\Carbon::parse($dendaTerlambat->tanggal_bayar)->format('d/m/Y') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Jumlah Bayar
                                </label>
                                <p class="text-sm text-gray-900 dark:text-gray-100">
                                    Rp {{ number_format($dendaTerlambat->jumlah_bayar, 0, ',', '.') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Kembalian
                                </label>
                                <p class="text-sm text-gray-900 dark:text-gray-100">
                                    Rp {{ number_format($dendaTerlambat->kembalian, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
