<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 20px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #9ca3af; padding: 8px 10px; text-align: left; }
        th { background: #e5e7eb; font-weight: bold; }
        .text-center { text-align: center; }
        .meta { margin-top: 10px; font-size: 11px; color: #4b5563; }
        .filters { margin-top: 15px; }
        .filters span { display: inline-block; margin-right: 15px; font-size: 11px; }
        .empty { margin-top: 40px; text-align: center; color: #6b7280; font-style: italic; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>

    <div class="meta">
        Dicetak pada: {{ $generatedAt->format('d/m/Y H:i') }}
    </div>

    @if(!empty(array_filter($filters)))
        <div class="filters">
            @foreach($filters as $label => $value)
                @if($value)
                    <span><strong>{{ $label }}:</strong> {{ $value }}</span>
                @endif
            @endforeach
        </div>
    @endif

    @if($data->isEmpty())
        <div class="empty">Tidak ada data buku populer yang tersedia.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No.</th>
                    <th style="width: 30%;">Judul Buku</th>
                    <th style="width: 20%;">Pengarang</th>
                    <th class="text-center" style="width: 10%;">Total Stok</th>
                    <th class="text-center" style="width: 10%;">Tersedia</th>
                    <th class="text-center" style="width: 10%;">Dipinjam</th>
                    <th class="text-center" style="width: 15%;">Jumlah Dipinjam</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $book)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->pengarang }}</td>
                        <td class="text-center">{{ $book->jml_buku }}</td>
                        <td class="text-center">{{ $book->jml_tersedia }}</td>
                        <td class="text-center">{{ $book->jml_dipinjam }}</td>
                        <td class="text-center">{{ $book->peminjaman_details_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
