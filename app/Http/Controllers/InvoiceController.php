<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailInvoice;
use App\Models\Invoice;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class InvoiceController extends BaseController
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
        $invoices = Invoice::with(['supplier', 'petugas'])
            ->orderBy('id_invoice')
            ->get();

        $totals = DB::table('detail_invoice')
            ->join('barang', 'detail_invoice.id_barang', '=', 'barang.id_barang')
            ->select('detail_invoice.id_invoice')
            ->selectRaw('SUM(COALESCE(NULLIF(detail_invoice.amount, 0), detail_invoice.quantity * barang.harga_jual)) AS total_bayar')
            ->groupBy('detail_invoice.id_invoice')
            ->pluck('total_bayar', 'id_invoice');

        $invoices->each(function (Invoice $invoice) use ($totals) {
            $invoice->setAttribute('total_bayar', (int) $totals->get($invoice->id_invoice, 0));
        });

        return view('invoice.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('invoice.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_invoice' => ['required', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'jatuh_tempo' => ['required', 'date'],
            'payment' => ['required', 'string', 'max:50'],
            'id_supplier' => ['required', 'exists:supplier,id_supplier'],
        ]);

        $invoice = Invoice::create([
            'no_invoice' => $data['no_invoice'],
            'tanggal' => $data['tanggal'],
            'jatuh_tempo' => $data['jatuh_tempo'],
            'payment' => $data['payment'],
            'total' => 0,
            'id_supplier' => $data['id_supplier'],
            'id_petugas' => $request->session()->get('id_petugas'),
        ]);

        return redirect()
            ->route('invoice.details.index', $invoice)
            ->with('success', 'Invoice berhasil dibuat. Silakan tambahkan barang.');
    }

    public function edit(Invoice $invoice)
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('invoice.edit', compact('invoice', 'suppliers'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'no_invoice' => ['required', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'jatuh_tempo' => ['required', 'date'],
            'payment' => ['required', 'string', 'max:50'],
            'id_supplier' => ['required', 'exists:supplier,id_supplier'],
        ]);

        $invoice->update($data);

        return redirect()->route('invoice.index')->with('success', 'Invoice berhasil diperbarui.');
    }

    public function destroy(Invoice $invoice)
    {
        DB::transaction(function () use ($invoice) {
            $lockedInvoice = Invoice::whereKey($invoice->id_invoice)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedInvoice->detailInvoices()->delete();
            $lockedInvoice->delete();
        });

        return redirect()->route('invoice.index')->with('success', 'Invoice berhasil dihapus.');
    }

    public function details(Invoice $invoice)
    {
        $invoice->load(['supplier', 'petugas']);
        $details = $invoice->detailInvoices()
            ->with('barang')
            ->orderBy('id_detail_invoice')
            ->get();
        $total = $this->calculateTotal($invoice);

        return view('invoice.details.index', compact('invoice', 'details', 'total'));
    }

    public function createDetail(Invoice $invoice)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('invoice.details.create', compact('invoice', 'barangs'));
    }

    public function storeDetail(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'id_barang' => ['required', 'exists:barang,id_barang'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($invoice, $data) {
            $lockedInvoice = Invoice::whereKey($invoice->id_invoice)
                ->lockForUpdate()
                ->firstOrFail();
            $barang = Barang::whereKey($data['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();
            $quantity = (int) $data['quantity'];

            $lockedInvoice->detailInvoices()->create([
                'id_barang' => $barang->id_barang,
                'quantity' => $quantity,
                'amount' => $quantity * (int) $barang->harga_jual,
            ]);

            $this->recalculateTotal($lockedInvoice);
        });

        return redirect()
            ->route('invoice.details.index', $invoice)
            ->with('success', 'Barang berhasil ditambahkan ke invoice.');
    }

    public function editDetail(Invoice $invoice, int $detail)
    {
        $detailInvoice = $invoice->detailInvoices()
            ->with('barang')
            ->whereKey($detail)
            ->firstOrFail();
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('invoice.details.edit', compact('invoice', 'detailInvoice', 'barangs'));
    }

    public function updateDetail(Request $request, Invoice $invoice, int $detail)
    {
        $data = $request->validate([
            'id_barang' => ['required', 'exists:barang,id_barang'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($invoice, $detail, $data) {
            $lockedInvoice = Invoice::whereKey($invoice->id_invoice)
                ->lockForUpdate()
                ->firstOrFail();
            $detailInvoice = $lockedInvoice->detailInvoices()
                ->whereKey($detail)
                ->firstOrFail();
            $barang = Barang::whereKey($data['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();
            $quantity = (int) $data['quantity'];

            $detailInvoice->update([
                'id_barang' => $barang->id_barang,
                'quantity' => $quantity,
                'amount' => $quantity * (int) $barang->harga_jual,
            ]);

            $this->recalculateTotal($lockedInvoice);
        });

        return redirect()
            ->route('invoice.details.index', $invoice)
            ->with('success', 'Detail invoice berhasil diperbarui.');
    }

    public function destroyDetail(Invoice $invoice, int $detail)
    {
        DB::transaction(function () use ($invoice, $detail) {
            $lockedInvoice = Invoice::whereKey($invoice->id_invoice)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedInvoice->detailInvoices()
                ->whereKey($detail)
                ->firstOrFail()
                ->delete();

            $this->recalculateTotal($lockedInvoice);
        });

        return redirect()
            ->route('invoice.details.index', $invoice)
            ->with('success', 'Barang berhasil dihapus dari invoice.');
    }

    public function cetak(Invoice $invoice)
    {
        $invoice->load(['supplier', 'petugas']);
        $details = $invoice->detailInvoices()
            ->with('barang')
            ->orderBy('id_detail_invoice')
            ->get();
        $total = $this->calculateTotal($invoice);

        return view('invoice.cetak', compact('invoice', 'details', 'total'));
    }

    private function recalculateTotal(Invoice $invoice): void
    {
        $invoice->update(['total' => $this->calculateTotal($invoice)]);
    }

    private function calculateTotal(Invoice $invoice): int
    {
        return (int) DB::table('detail_invoice')
            ->join('barang', 'detail_invoice.id_barang', '=', 'barang.id_barang')
            ->where('detail_invoice.id_invoice', $invoice->id_invoice)
            ->sum(DB::raw('COALESCE(NULLIF(detail_invoice.amount, 0), detail_invoice.quantity * barang.harga_jual)'));
    }
}
