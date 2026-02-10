<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $penjualans = Penjualan::orderBy('created_at', 'desc')->get();
        return view('penjualan.index', compact('penjualans'));
    }

    // FORM TAMBAH DATA
    public function create()
    {
        return view('penjualan.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'    => 'required|string',
            'nama_barang'       => 'required|string',
            'tanggal_penjualan' => 'required|date',
        ]);

        Penjualan::create($validated);

        return redirect()->route('penjualan.index')
                         ->with('success', 'Data penjualan berhasil ditambahkan');
    }

    // FORM EDIT DATA
    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        return view('penjualan.edit', compact('penjualan'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pelanggan'    => 'required|string',
            'nama_barang'       => 'required|string',
            'tanggal_penjualan' => 'required|date',
        ]);

        $penjualan = Penjualan::findOrFail($id);
        $penjualan->update($validated);

        return redirect()->route('penjualan.index')
                         ->with('success', 'Data penjualan berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')
                         ->with('success', 'Data penjualan berhasil dihapus');
    }
}
