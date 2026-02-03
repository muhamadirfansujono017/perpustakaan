<title>Tambah Peminjaman</title>
<x-app-layout>
    <x-slot name="header">
        <div class="flex gap-3 items-center">
            <a href="{{ route('peminjaman.index') }}" class="text-white font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Tambah Peminjaman') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf

                        <!-- Header Peminjaman -->
                        <div class="mb-8">
                            <h3
                                class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                                Informasi Peminjaman
                            </h3>

                            <div class="grid grid-cols-1 gap-4">
                                <!-- Tanggal Pinjam -->
                                <div>
                                    <label for="tanggal_pinjam"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Tanggal Pinjam <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                                        value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                        required>
                                    @error('tanggal_pinjam')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Anggota -->
                                @if (Auth::user()->role === 'Admin')
                                    <div>
                                        <label for="anggota_id"
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Anggota <span class="text-red-500">*</span>
                                        </label>
                                        <select id="anggota_id" name="anggota_id"
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                            required>
                                            <option value="">Pilih Anggota</option>
                                            @foreach ($anggota as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('anggota_id') == $item->id ? 'selected' : '' }}>
                                                    {{ $item->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('anggota_id')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif

                                <!-- Lama Pinjam -->
                                <div>
                                    <label for="lama_pinjam"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Lama Pinjam <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex gap-2">
                                        <input type="number" id="lama_pinjam" name="lama_pinjam"
                                            value="{{ old('lama_pinjam', 1) }}"
                                            class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                            min="1" required>
                                        <select id="satuan" name="satuan"
                                            class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                            required>
                                            <option value="hari"
                                                {{ old('satuan', 'hari') == 'hari' ? 'selected' : '' }}>Hari</option>
                                            <option value="minggu" {{ old('satuan') == 'minggu' ? 'selected' : '' }}>
                                                Minggu</option>
                                            <option value="bulan" {{ old('satuan') == 'bulan' ? 'selected' : '' }}>
                                                Bulan</option>
                                        </select>
                                    </div>
                                    @error('lama_pinjam')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    @error('satuan')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Total Hari -->
                                <input type="hidden" id="total_hari" name="total_hari"
                                    value="{{ old('total_hari', 1) }}" hidden readonly>
                                <div>
                                    <label for="tanggal_jatuh_tempo"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo"
                                        value="{{ old('tanggal_jatuh_tempo') }}"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-white"
                                        required readonly>
                                    @error('tanggal_jatuh_tempo')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Detail Buku -->
                        <div class="mb-8">
                            <div
                                class="flex justify-between items-center mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    Detail Buku
                                </h3>
                                <button type="button" onclick="addBukuRow()"
                                    class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors duration-200">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Tambah Buku
                                </button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                Buku <span class="text-red-500">*</span>
                                            </th>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                Jumlah <span class="text-red-500">*</span>
                                            </th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="bukuRows"
                                        class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                        <tr class="buku-row">
                                            <td class="px-4 py-3">
                                                <select name="buku_id[]"
                                                    class="buku-select w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                                    required>
                                                    <option value="">Pilih Buku</option>
                                                    @foreach ($buku as $item)
                                                        <option value="{{ $item->id }}"
                                                            data-tersedia="{{ $item->jml_tersedia }}">
                                                            {{ $item->judul }} - {{ $item->kategori->nama_kategori }}
                                                            (Tersedia: {{ $item->jml_tersedia }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" name="jumlah[]"
                                                    class="jumlah-input w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                                    min="1" value="1" required>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <button type="button" onclick="removeBukuRow(this)"
                                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('peminjaman.index') }}"
                                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Simpan Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            let bukuCounter = 1;

            function calculateTotalHari() {
                const lamaPinjam = parseInt(document.getElementById('lama_pinjam').value) || 0;
                const satuan = document.getElementById('satuan').value;
                let totalHari = 0;

                switch (satuan) {
                    case 'hari':
                        totalHari = lamaPinjam * 1;
                        break;
                    case 'minggu':
                        totalHari = lamaPinjam * 7;
                        break;
                    case 'bulan':
                        totalHari = lamaPinjam * 30;
                        break;
                }

                document.getElementById('total_hari').value = totalHari;
                calculateTanggalJatuhTempo();
            }

            function calculateTanggalJatuhTempo() {
                const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
                const totalHari = parseInt(document.getElementById('total_hari').value) || 0;

                if (tanggalPinjam && totalHari > 0) {
                    const tanggal = new Date(tanggalPinjam);
                    tanggal.setDate(tanggal.getDate() + totalHari);

                    const formattedDate = tanggal.toISOString().split('T')[0];
                    document.getElementById('tanggal_jatuh_tempo').value = formattedDate;
                }
            }

            // Event listeners for calculations
            document.addEventListener('DOMContentLoaded', function() {
                const lamaPinjamInput = document.getElementById('lama_pinjam');
                const satuanSelect = document.getElementById('satuan');
                const tanggalPinjamInput = document.getElementById('tanggal_pinjam');

                lamaPinjamInput.addEventListener('input', calculateTotalHari);
                satuanSelect.addEventListener('change', calculateTotalHari);
                tanggalPinjamInput.addEventListener('change', calculateTanggalJatuhTempo);

                // Add change event listeners to existing book selects
                document.querySelectorAll('.buku-select').forEach(select => {
                    select.addEventListener('change', updateBookOptions);
                });

                // Initial calculation
                calculateTotalHari();
            });

            function updateBookOptions() {
                const allSelects = document.querySelectorAll('.buku-select');
                const selectedValues = Array.from(allSelects).map(select => select.value).filter(value => value !== '');

                allSelects.forEach(select => {
                    const currentValue = select.value;
                    const options = select.querySelectorAll('option');

                    options.forEach(option => {
                        if (option.value !== '') {
                            // Hide option if it's selected in another dropdown and not the current one
                            if (selectedValues.includes(option.value) && option.value !== currentValue) {
                                option.style.display = 'none';
                                option.disabled = true;
                            } else {
                                option.style.display = 'block';
                                option.disabled = false;
                            }
                        }
                    });
                });
            }

            function addBukuRow() {
                const tbody = document.getElementById('bukuRows');
                const newRow = document.createElement('tr');
                newRow.className = 'buku-row';
                newRow.innerHTML = `
                <td class="px-4 py-3">
                    <select name="buku_id[]" class="buku-select w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white" required>
                        <option value="">Pilih Buku</option>
                        @foreach ($buku as $item)
                            <option value="{{ $item->id }}" data-tersedia="{{ $item->jml_tersedia }}">
                                {{ $item->judul }} - {{ $item->kategori->nama_kategori }} (Tersedia: {{ $item->jml_tersedia }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="jumlah[]" class="jumlah-input w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white" min="1" value="1" required>
                </td>
                <td class="px-4 py-3 text-center">
                    <button type="button" onclick="removeBukuRow(this)" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </td>
            `;
                tbody.appendChild(newRow);
                bukuCounter++;

                // Add change event listener to the new select
                const newSelect = newRow.querySelector('.buku-select');
                newSelect.addEventListener('change', updateBookOptions);

                // Update options for all selects to hide already selected books
                updateBookOptions();
            }

            function removeBukuRow(button) {
                const row = button.closest('tr');
                const tbody = document.getElementById('bukuRows');
                if (tbody.children.length > 1) {
                    row.remove();
                    // Update options for all selects to show available books again
                    updateBookOptions();
                } else {
                    alert('Minimal harus ada satu buku yang dipinjam!');
                }
            }

            // Validate jumlah tidak melebihi tersedia
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('buku-select')) {
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const tersedia = parseInt(selectedOption.dataset.tersedia);
                    const jumlahInput = e.target.closest('tr').querySelector('.jumlah-input');

                    if (tersedia) {
                        jumlahInput.max = tersedia;
                        if (parseInt(jumlahInput.value) > tersedia) {
                            jumlahInput.value = tersedia;
                        }
                    }
                }
            });

            // Prevent form submission if no books selected
            document.querySelector('form').addEventListener('submit', function(e) {
                const bukuSelects = document.querySelectorAll('.buku-select');
                let hasValidSelection = false;

                bukuSelects.forEach(select => {
                    if (select.value) {
                        hasValidSelection = true;
                    }
                });

                if (!hasValidSelection) {
                    e.preventDefault();
                    alert('Silakan pilih minimal satu buku untuk dipinjam!');
                }
            });
        </script>
    @endpush
</x-app-layout>
