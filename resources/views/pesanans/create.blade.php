@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Tambah Pesanan Baru</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('pesanans.store') }}" method="POST">
                        @csrf

                        {{-- Nama Pelanggan --}}
                        <div class="mb-3">
                            <label for="namapelanggan" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control @error('namapelanggan') is-invalid @enderror"
                                id="namapelanggan" name="namapelanggan"
                                value="{{ old('namapelanggan') }}" placeholder="Masukkan nama pelanggan baru" required>
                            @error('namapelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nomor HP --}}
                        <div class="mb-3">
                            <label for="nohp" class="form-label">Nomor HP (Opsional)</label>
                            <input type="text" class="form-control @error('nohp') is-invalid @enderror"
                                id="nohp" name="nohp" value="{{ old('nohp') }}" placeholder="Contoh: 08123456789">
                            @error('nohp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pilih Meja --}}
                        <div class="mb-3">
                            <label for="idmeja" class="form-label">Pilih Meja</label>
                            <select name="idmeja" id="idmeja" class="form-select" required>
                                <option value="">-- Pilih Meja --</option>
                                @foreach ($mejas as $meja)
                                    <option value="{{ $meja->idmeja }}">
                                        Meja {{ $meja->nomor_meja }} ({{ ucfirst($meja->status) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Daftar Menu Pesanan --}}
                        <div class="mb-3">
                            <label class="form-label">Menu Pesanan</label>
                            <div id="menu-container">
                                <div class="menu-item border rounded p-3 mb-2">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <select name="pesanan[]" class="form-select" required onchange="calculateTotal()">
                                                <option value="">-- Pilih Menu --</option>
                                                @foreach ($menus as $menu)
                                                    <option value="{{ $menu->idmenu }}" data-harga="{{ $menu->harga }}">
                                                        {{ $menu->namamenu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" name="jumlah[]" class="form-control" value="1" min="1"
                                                required onchange="calculateTotal()">
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger" onclick="removeMenu(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-success btn-sm mt-2" onclick="addMenu()">
                                + Tambah Menu
                            </button>
                        </div>

                        {{-- Total Harga --}}
                        <div class="mb-3">
                            <div class="alert alert-info">
                                <strong>Total Harga:</strong>
                                <div id="total-harga" class="fs-5 text-primary mt-2">Rp 0</div>
                            </div>
                        </div>

                        {{-- ID User --}}
                        <input type="hidden" name="iduser" value="{{ auth()->id() }}">

                        {{-- Tombol Aksi --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('pesanans.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Pesanan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Dinamis --}}
<script>
function addMenu() {
    const container = document.getElementById('menu-container');
    const item = container.firstElementChild.cloneNode(true);
    item.querySelector('select').selectedIndex = 0;
    item.querySelector('input').value = 1;
    container.appendChild(item);
}

function removeMenu(button) {
    const container = document.getElementById('menu-container');
    if (container.children.length > 1) {
        button.closest('.menu-item').remove();
        calculateTotal();
    }
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('#menu-container .menu-item').forEach(item => {
        const select = item.querySelector('select');
        const jumlah = parseInt(item.querySelector('input').value) || 0;
        const harga = parseInt(select.selectedOptions[0]?.getAttribute('data-harga')) || 0;
        total += harga * jumlah;
    });
    document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endsection
