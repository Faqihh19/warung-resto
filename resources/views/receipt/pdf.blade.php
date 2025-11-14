<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk - {{ $transaksi->idtransaksi }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid black;
            padding-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .section {
            margin-bottom: 15px;
        }

        .section-title {
            font-weight: bold;
            border-bottom: 1px solid black;
            margin-bottom: 5px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .total {
            border-top: 1px solid black;
            padding-top: 5px;
            margin-top: 10px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            border-top: 1px solid black;
            padding-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid black;
            padding: 5px;
        }

        table th {
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Warung Babe</div>
        <div class="subtitle">Warung Rumahan</div>
        <div class="info">
            Jl. Buluh, Gg.Hj.Sebin No 31C<br>
            Telp: 085770090166
        </div>
    </div>

    <div class="section">
        <div class="section-title">INFORMASI TRANSAKSI</div>
        <div class="row">
            <span>No. Struk:</span>
            <span>{{ $transaksi->idtransaksi }}</span>
        </div>
        <div class="row">
            <span>Tanggal:</span>
            <span>{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span>Kasir:</span>
            <span>{{ $transaksi->pesanan->user->namauser ?? 'Admin' }}</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">DETAIL PESANAN</div>
        <div class="row">
            <span>Pelanggan:</span>
            <span>{{ $transaksi->pesanan->pelanggan->namapelanggan }}</span>
        </div>
        <div class="menu-list mt-3">
            <strong>Detail Pesanan:</strong>
            <table width="100%" cellspacing="0" cellpadding="4" border="1">
                <thead>
                    <tr>
                        <th style="text-align:left;">Menu</th>
                        <th style="text-align:center;">Jumlah</th>
                        <th style="text-align:right;">Harga</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->pesanan->detailPesanans as $item)
                        <tr>
                            <td>{{ $item->menu->namamenu ?? '-' }}</td>
                            <td style="text-align:center;">{{ $item->jumlah }}</td>
                            <td style="text-align:right;">Rp {{ number_format($item->menu->harga ?? 0, 0, ',', '.') }}</td>
                            <td style="text-align:right;">Rp
                                {{ number_format(($item->menu->harga ?? 0) * $item->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <div class="section">
        <div class="section-title">RINCIAN PEMBAYARAN</div>
        <div class="row">
            @php
                $subtotal = 0;
                foreach ($transaksi->pesanan->detailPesanans as $item) {
                    $subtotal += ($item->menu->harga ?? 0) * $item->jumlah;
                }
            @endphp
            <div class="section">
                <div class="section-title">RINCIAN PEMBAYARAN</div>
                <div class="row">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="row total">
                    <span>TOTAL:</span>
                    <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                </div>
                <div class="row">
                    <span>Bayar:</span>
                    <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
                </div>
                <div class="row">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="row">
                <span>Status:</span>
                <span>{{ strtoupper($transaksi->status) }}</span>
            </div>
        </div>

        <div class="footer">
            <div>TERIMA KASIH</div>
            <div>Struk ini adalah bukti pembayaran yang sah</div>
        </div>
</body>

</html>