<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pesanan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #dbeafe;
        }

        h3 {
            text-align: center;
            margin-bottom: 10px;
        }

        .text-end {
            text-align: right;
        }
    </style>
</head>

<body>
    <h3>Laporan Pesanan</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanans as $psn)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($psn->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $psn->pelanggan->namapelanggan ?? '-' }}</td>

                    {{-- Menu --}}
                    <td>
                        @if($psn->detailPesanans->count() > 0)
                            @foreach($psn->detailPesanans as $detail)
                                {{ $detail->menu->namamenu ?? 'Menu tidak ditemukan' }}<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>

                    {{-- Jumlah --}}
                    <td>
                        @if($psn->detailPesanans->count() > 0)
                            @foreach($psn->detailPesanans as $detail)
                                {{ $detail->jumlah ?? 0 }}<br>
                            @endforeach
                        @else
                            0
                        @endif
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($psn->transaksi)
                            Sudah Bayar
                        @else
                            Belum Bayar
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <div class="text-end">
        <p><strong>Total Pesanan:</strong> {{ $pesanans->count() }}</p>
        <p><strong>Belum Bayar:</strong> {{ $pesanans->filter(fn($p) => !$p->transaksi)->count() }}</p>
    </div>
</body>

</html>