<title>Pembayaran Denda</title>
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
                {{ __('Pembayaran Denda') }}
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
                                Jatuh Tempo
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Hari Terlambat
                            </label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                @php
                                    $today = now()->startOfDay();
                                    $dueDate = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
                                    $hariTerlambat = abs($today->diffInDays($dueDate, false));
                                @endphp
                                {{ $hariTerlambat }} hari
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
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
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

            <!-- Form Pembayaran Denda -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        Form Pembayaran Denda
                    </h3>

                    <form action="{{ route('denda.store') }}" method="POST" class="space-y-6" onsubmit="return validatePayment()">
                        @csrf

                        <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

                        <div>
                            <label for="kebijakan_denda_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Kebijakan Denda <span class="text-red-500">*</span>
                            </label>
                            <select id="kebijakan_denda_id" name="kebijakan_denda_id" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Kebijakan Denda</option>
                                @foreach ($kebijakanDendas as $kebijakan)
                                    <option value="{{ $kebijakan->id }}"
                                        data-denda="{{ $kebijakan->denda_per_hari }}">{{ $kebijakan->keterangan }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="kebijakan_denda_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <div class="flex gap-3 items-center">
                            <div class="w-full">
                                <label for="denda_per_hari"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Denda Per Hari <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="denda_per_hari" name="denda_per_hari" required min="0"
                                    class="w-full text-end px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-white"
                                    placeholder="0" readonly>
                            </div>

                            <div class="w-full">
                                <label for="jml_hari_terlambat"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Jumlah Hari Terlambat <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="jml_hari_terlambat" name="jml_hari_terlambat" required
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-white text-center"
                                    placeholder="Masukkan jumlah hari terlambat" readonly>
                            </div>

                            <div class="w-full">
                                <label for="total_denda"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Total Denda <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="total_denda" name="total_denda" required min="0"
                                    class="w-full px-3 text-end py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-white"
                                    placeholder="0" readonly>
                            </div>
                        </div>

                        <div>
                            <label for="tanggal_bayar"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal Bayar <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="tanggal_bayar" name="tanggal_bayar" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label for="jumlah_bayar"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jumlah Bayar <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="jumlah_bayar" name="jumlah_bayar" required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-end"
                                placeholder="0">
                            <div id="jumlah_bayar_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <div>
                            <label for="kembalian"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Kembalian
                            </label>
                            <input type="number" id="kembalian" name="kembalian" min="0" readonly
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm bg-gray-100 dark:bg-gray-900 dark:text-white text-end"
                                placeholder="0">
                        </div>


                        <div class="flex justify-end space-x-3 pt-4">
                            <a href="{{ route('denda.index') }}"
                                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Simpan Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kebijakanDendaSelect = document.getElementById('kebijakan_denda_id');
            const dendaPerHariInput = document.getElementById('denda_per_hari');
            const jmlHariTerlambatInput = document.getElementById('jml_hari_terlambat');
            const totalDendaInput = document.getElementById('total_denda');
            const jumlahBayarInput = document.getElementById('jumlah_bayar');
            const kembalianInput = document.getElementById('kembalian');
            const tanggalBayarInput = document.getElementById('tanggal_bayar');

            // Set default values
            @php
                $today = now()->startOfDay();
                $dueDate = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
                $hariTerlambat = abs($today->diffInDays($dueDate, false));
            @endphp
            jmlHariTerlambatInput.value = {{ $hariTerlambat }};
            tanggalBayarInput.value = new Date().toISOString().split('T')[0];

            // Event listener for kebijakan denda selection
            kebijakanDendaSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const dendaPerHari = selectedOption.getAttribute('data-denda');

                if (dendaPerHari) {
                    dendaPerHariInput.value = dendaPerHari;
                    calculateTotalDenda();
                } else {
                    dendaPerHariInput.value = '';
                    totalDendaInput.value = '';
                    kembalianInput.value = '';
                }
            });

            // Calculate total denda
            function calculateTotalDenda() {
                const dendaPerHari = parseInt(dendaPerHariInput.value) || 0;
                const jmlHariTerlambat = parseInt(jmlHariTerlambatInput.value) || 0;
                const totalDenda = dendaPerHari * jmlHariTerlambat;
                totalDendaInput.value = totalDenda;
                calculateKembalian();
            }

            // Calculate kembalian
            function calculateKembalian() {
                const totalDenda = parseInt(totalDendaInput.value) || 0;
                const jumlahBayar = parseInt(jumlahBayarInput.value) || 0;
                const kembalian = jumlahBayar - totalDenda;
                kembalianInput.value = kembalian > 0 ? kembalian : 0;
            }

            // Event listeners
            dendaPerHariInput.addEventListener('input', calculateTotalDenda);
            jumlahBayarInput.addEventListener('input', calculateKembalian);
        });

        // Payment validation function
        function validatePayment() {
            const totalDenda = parseInt(document.getElementById('total_denda').value) || 0;
            const jumlahBayar = parseInt(document.getElementById('jumlah_bayar').value) || 0;
            const kebijakanDendaId = document.getElementById('kebijakan_denda_id').value;
            
            // Hide all error messages first
            document.getElementById('kebijakan_denda_error').classList.add('hidden');
            document.getElementById('jumlah_bayar_error').classList.add('hidden');

            let isValid = true;

            // Check if kebijakan denda is selected
            if (!kebijakanDendaId) {
                document.getElementById('kebijakan_denda_error').textContent = 'Silakan pilih kebijakan denda terlebih dahulu.';
                document.getElementById('kebijakan_denda_error').classList.remove('hidden');
                isValid = false;
            }

            // Check if jumlah bayar is provided
            if (jumlahBayar <= 0) {
                document.getElementById('jumlah_bayar_error').textContent = 'Silakan masukkan jumlah bayar yang valid.';
                document.getElementById('jumlah_bayar_error').classList.remove('hidden');
                isValid = false;
            }
            // Check if jumlah bayar is sufficient
            else if (jumlahBayar < totalDenda) {
                document.getElementById('jumlah_bayar_error').textContent = 'Jumlah bayar harus sama dengan atau lebih besar dari total denda (Rp ' + totalDenda.toLocaleString('id-ID') + ').';
                document.getElementById('jumlah_bayar_error').classList.remove('hidden');
                isValid = false;
            }

            return isValid;
        }
    </script>
</x-app-layout>
