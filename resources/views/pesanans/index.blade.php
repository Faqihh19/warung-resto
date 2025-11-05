@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Data Pesanan</h4>
                    <a href="{{ route('pesanans.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Pesanan
                    </a>
                </div>

                <div class="card-body">
                    {{-- Alert sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Jika ada data --}}
                    @if($pesanans->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Daftar Menu</th>
                                    <th>Pelanggan</th>
                                    <th>Total Item</th>
                                    <th>Total Harga</th>
                                    <th>Status</th>
                                    <th>Kasir / Waiter</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pesanans as $pesanan)
                                    @php
                                        $totalHarga = 0;
                                        foreach ($pesanan->detailPesanans as $detail) {
                                            $totalHarga += $detail->jumlah * $detail->menu->harga;
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $pesanan->idpesanan }}</td>

                                        {{-- Daftar Menu --}}
                                        <td>
                                            <ul class="mb-0 ps-3">
                                                @foreach($pesanan->detailPesanans as $detail)
                                                    <li>
                                                        {{ $detail->menu->namamenu }} 
                                                        ({{ $detail->jumlah }}x) - 
                                                        Rp {{ number_format($detail->menu->harga, 0, ',', '.') }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>

                                        {{-- Nama pelanggan --}}
                                        <td>{{ $pesanan->pelanggan->namapelanggan }}</td>

                                        {{-- Total item --}}
                                        <td>{{ $pesanan->detailPesanans->sum('jumlah') }}</td>

                                        {{-- Total harga --}}
                                        <td>Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>

                                        {{-- Status (contoh: sudah bayar / belum) --}}
                                        <td>
                                            @if($pesanan->transaksis && $pesanan->transaksis->count() > 0)
                                                <span class="badge bg-success">Sudah Lunas</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Belum Bayar</span>
                                            @endif
                                        </td>

                                        {{-- User (Kasir/Waiter) --}}
                                        <td>{{ $pesanan->user->name ?? '-' }}</td>

                                        {{-- Tanggal --}}
                                        <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>

                                        {{-- Aksi --}}
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('pesanans.show', $pesanan->idpesanan) }}" 
                                                   class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('pesanans.edit', $pesanan->idpesanan) }}" 
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('pesanans.destroy', $pesanan->idpesanan) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="text-center py-4">
                            <h5 class="text-muted">Belum ada data pesanan</h5>
                            <p class="text-muted">Klik tombol "Tambah Pesanan" untuk menambah pesanan pertama.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
