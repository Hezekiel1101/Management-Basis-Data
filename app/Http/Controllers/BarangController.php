<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class BarangController extends BaseController
{
    public function __construct()
    {
        $this->middleware(function (Request $request, $next) {
            if (!$request->session()->has('id_petugas')) {
                return redirect()->route('login');
            }

            return $next($request);
        });
    }

    public function index()
    {
        $barangs = Barang::orderBy('id_barang')->get();

        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Produk berhasil dihapus.');
    }
}
