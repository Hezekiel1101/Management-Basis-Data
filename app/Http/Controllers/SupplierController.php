<?php

namespace App\Http\Controllers;

use App\Models\DetailInvoice;
use App\Models\Invoice;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class SupplierController extends BaseController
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
        $suppliers = Supplier::orderBy('id_supplier')->get();

        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
        ]);

        Supplier::create($data);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
        ]);

        $supplier->update($data);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        DB::transaction(function () use ($supplier) {
            $invoiceIds = $supplier->invoices()->pluck('id_invoice');

            DetailInvoice::whereIn('id_invoice', $invoiceIds)->delete();
            Invoice::where('id_supplier', $supplier->id_supplier)->delete();
            $supplier->delete();
        });

        return redirect()->route('supplier.index')->with('success', 'Supplier dan invoice terkait berhasil dihapus.');
    }
}
