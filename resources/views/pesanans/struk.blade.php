<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Struk Pesanan #{{ $pesanan->idpesanan }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #000;
            padding: 5px;
        }

        .table th {
            background: #eee;
        }

        .right {
            text-align: right;
        }

        .mt-2 {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="center">
        <h2>Warung Babe</h2>
        <small>Jl. Buluh, Gg.Hj.Sebin No 31C</small>
        <hr>
    </div>

    <p><strong>ID Pesanan:</strong> {{ $pesanan->idpesanan }}</p>
    <p><strong>Pelanggan:</strong> {{ $pesanan->pelanggan->namapelanggan }} ({{ $pesanan->pelanggan->nohp }})</p>
    <p><strong>Tanggal:</strong> {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
    <hr>

    <table class="table">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan->detailPesanans as $detail)
                <tr>
                    <td>{{ $detail->menu->namamenu ?? 'Menu tidak ditemukan' }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td class="right">Rp {{ number_format($detail->menu->harga ?? 0, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format(($detail->menu->harga ?? 0) * $detail->jumlah, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>


    </table>

    @php
        $total = 0;
        foreach ($pesanan->detailPesanans as $detail) {
            $total += ($detail->menu->harga ?? 0) * $detail->jumlah;
        }
    @endphp

    <p class="right mt-2">
        <strong>Total:</strong>
        Rp {{ number_format($total, 0, ',', '.') }}
    </p>


    @if ($pesanan->transaksi)
        <p class="right"><strong>Bayar:</strong> Rp {{ number_format($pesanan->transaksi->bayar, 0, ',', '.') }}</p>
        <p class="right"><strong>Kembalian:</strong> Rp
            {{ number_format($pesanan->transaksi->kembalian, 0, ',', '.') }}
        </p>
    @endif

    <div class="center mt-2">
        <p>Terima kasih atas kunjungan Anda!</p>
    </div>
</body>

</html>