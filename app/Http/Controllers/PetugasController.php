<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Nota;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class PetugasController extends BaseController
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
        $petugas = Petugas::orderBy('id_petugas')->get();

        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:100'],
        ]);

        Petugas::create($data);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(Petugas $petugas)
    {
        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, Petugas $petugas)
    {
        $data = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:100'],
        ]);

        $petugas->update($data);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil diperbarui.');
    }

    public function destroy(Petugas $petugas)
    {
        DB::transaction(function () use ($petugas) {
            Invoice::where('id_petugas', $petugas->id_petugas)
                ->update(['id_petugas' => null]);
            Nota::where('id_petugas', $petugas->id_petugas)
                ->update(['id_petugas' => null]);

            $petugas->delete();
        });

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil dihapus.');
    }
}
