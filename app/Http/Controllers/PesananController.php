<?php

namespace App\Http\Controllers;

use App\Models\detailPesanan;
use PDF;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanans = Pesanan::with(['detailPesanans.menu', 'pelanggan', 'user'])->get();
        return view('pesanans.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all();
        $mejas = Meja::where('status', 'tersedia')->get();
        $pelanggans = Pelanggan::all();
        return view('pesanans.create', compact('menus', 'pelanggans', 'mejas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namapelanggan' => 'required|string|max:100',
            'nohp' => 'nullable|string|max:20',
            'pesanan' => 'required|array|min:1',
            'pesanan.*' => 'exists:menus,idmenu',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'integer|min:1'
        ]);

        // Buat pelanggan baru
        $pelanggan = Pelanggan::create([
            'namapelanggan' => $request->namapelanggan,
            'nohp' => $request->nohp ?? '-',
            'alamat' => '-',
        ]);

        // Tambahkan user login
        $request->merge([
            'iduser' => auth()->id(),
            'idpelanggan' => $pelanggan->idpelanggan,
        ]);

        $order = Pesanan::create($request->only(['idpelanggan', 'iduser', 'idmeja']));
        Meja::where('idmeja', $request->idmeja)->update([
            'status' => 'terisi'
        ]);
        foreach ($request->pesanan as $index => $productId) {
            detailPesanan::create([
                'idpesanan' => $order->idpesanan,
                'idmenu' => $productId,
                'jumlah' => $request->jumlah[$index],
            ]);
        }
        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['detailPesanans.menu', 'pelanggan', 'user']);
        return view('pesanans.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pesanan $pesanan)
    {
        $menus = Menu::all();
        $pelanggans = Pelanggan::all();
        $mejas = Meja::where('status', 'tersedia')
            ->orWhere('idmeja', $pesanan->idmeja) // biar meja pesanan lama tetap muncul
            ->get();

        return view('pesanans.edit', compact('pesanan', 'menus', 'pelanggans', 'mejas'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'idmeja' => 'required|exists:mejas,idmeja',
            'pesanan' => 'required|array|min:1',
            'pesanan.*' => 'exists:menus,idmenu',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'integer|min:1',
        ]);

        // Update meja kalau berubah
        if ($pesanan->idmeja != $request->idmeja) {
            // Kembalikan status meja lama ke tersedia
            \App\Models\Meja::where('idmeja', $pesanan->idmeja)->update(['status' => 'tersedia']);

            // Tandai meja baru jadi terisi
            \App\Models\Meja::where('idmeja', $request->idmeja)->update(['status' => 'terisi']);

            $pesanan->idmeja = $request->idmeja;
        }

        // Update pelanggan kalau ada perubahan
        if ($request->has('idpelanggan')) {
            $pesanan->idpelanggan = $request->idpelanggan;
        }

        // Update user terakhir yang mengedit
        $pesanan->iduser = auth()->id();
        $pesanan->save();

        // Hapus semua detail pesanan lama
        $pesanan->detailPesanans()->delete();

        // Tambah ulang detail pesanan baru
        foreach ($request->pesanan as $index => $idmenu) {
            \App\Models\detailPesanan::create([
                'idpesanan' => $pesanan->idpesanan,
                'idmenu' => $idmenu,
                'jumlah' => $request->jumlah[$index],
            ]);
        }

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->idmeja) {
            $meja = Meja::find($pesanan->idmeja);
            if ($meja) {
                $meja->status = 'Tersedia';
                $meja->save();
            }
        }

        $pesanan->delete();

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil dihapus, meja sudah tersedia kembali.');
    }

    public function cetak(Pesanan $pesanan)
    {
        $pesanan->load(['detailPesanans.menu', 'pelanggan', 'user', 'transaksi']);

        $pdf = PDF::loadView('pesanans.struk', compact('pesanan'))
            ->setPaper('A5', 'portrait');
        return $pdf->download('Struk_Pesanan_' . $pesanan->idpesanan . '.pdf');
    }

}