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
        .text-right { text-align: right; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 600; }
        .badge-success { background: #bbf7d0; color: #166534; }
        .badge-warning { background: #fef08a; color: #854d0e; }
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

    @if(($meta['has_filter'] ?? false) && $data->isEmpty())
        <div class="empty">Tidak ada data peminjaman yang sesuai dengan filter.</div>
    @elseif(!$meta['has_filter'] && $data->isEmpty())
        <div class="empty">Silakan terapkan filter untuk menampilkan data peminjaman.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No.</th>
                    <th style="width: 20%;">Anggota</th>
                    <th class="text-center" style="width: 15%;">Tanggal Pinjam</th>
                    <th class="text-center" style="width: 15%;">Jatuh Tempo</th>
                    <th class="text-center" style="width: 10%;">Jumlah Buku</th>
                    <th class="text-center" style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->anggota->nama ?? '-' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $item->jml_pinjam_buku }}</td>
                        <td class="text-center">
                            @php $status = $item->status_peminjaman; @endphp
                            <span class="badge {{ $status === 'Dikembalikan' ? 'badge-success' : 'badge-warning' }}">
                                {{ $status }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
