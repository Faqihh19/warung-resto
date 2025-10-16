<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use PDF;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanans = Pesanan::with(['menu', 'pelanggan', 'user'])->get();
        return view('pesanans.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all();
        $mejas = \App\Models\Meja::where('status', 'tersedia')->get();
        $pelanggans = Pelanggan::all();
        return view('pesanans.create', compact('menus', 'pelanggans', 'mejas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idmenu' => 'required|exists:menus,idmenu',
            'namapelanggan' => 'required|string|max:100',
            'nohp' => 'nullable|string|max:20',
            'jumlah' => 'required|integer|min:1',
        ]);

        // Buat pelanggan baru
        $pelanggan = \App\Models\Pelanggan::create([
            'namapelanggan' => $request->namapelanggan,
            'nohp' => $request->nohp ?? '-',
            'alamat' => '-',
        ]);

        // Tambahkan user login
        $request->merge([
            'iduser' => auth()->id(),
            'idpelanggan' => $pelanggan->idpelanggan,
        ]);

        \App\Models\Pesanan::create($request->only(['idmenu', 'idpelanggan', 'jumlah', 'iduser', 'idmeja']));
        \App\Models\Meja::where('idmeja', $request->idmeja)->update([
            'status' => 'terisi'
        ]);
        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['menu', 'pelanggan', 'user']);
        return view('pesanans.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pesanan $pesanan)
    {
        $menus = Menu::all();
        $pelanggans = Pelanggan::all();
        return view('pesanans.edit', compact('pesanan', 'menus', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'idmenu' => 'required|exists:menus,idmenu',
            'idpelanggan' => 'required|exists:pelanggans,idpelanggan',
            'jumlah' => 'required|integer|min:1',
        ]);

        $pesanan->update($request->all());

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
        $pesanan->load(['menu', 'pelanggan', 'user', 'transaksi']);

        $pdf = PDF::loadView('pesanans.struk', compact('pesanan'))
            ->setPaper('A5', 'portrait');
        return $pdf->download('Struk_Pesanan_' . $pesanan->idpesanan . '.pdf');
    }

}