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
        .badge-danger { background: #fecaca; color: #991b1b; }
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
        <div class="empty">Tidak ada data denda yang sesuai dengan filter.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No.</th>
                    <th style="width: 20%;">Anggota</th>
                    <th class="text-center" style="width: 15%;">Tanggal Jatuh Tempo</th>
                    <th class="text-center" style="width: 10%;">Hari Terlambat</th>
                    <th class="text-right" style="width: 15%;">Denda / Hari</th>
                    <th class="text-right" style="width: 15%;">Total Denda</th>
                    <th class="text-center" style="width: 15%;">Tanggal Bayar</th>
                    <th class="text-center" style="width: 10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->peminjaman->anggota->nama ?? '-' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $item->jml_hari_terlambat }} hari</td>
                        <td class="text-right">{{ $item->denda_per_hari === '-' ? '-' : 'Rp ' . number_format($item->denda_per_hari) }}</td>
                        <td class="text-right">{{ $item->total_denda === '-' ? '-' : 'Rp ' . number_format($item->total_denda) }}</td>
                        <td class="text-center">{{ $item->tanggal_bayar === '-' ? '-' : \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $item->status === 'Sudah Bayar' ? 'badge-success' : 'badge-danger' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
