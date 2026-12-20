<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\DetailNota;
use App\Models\Nota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NotaController extends BaseController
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

    public function index(): View
    {
        $notas = Nota::query()
            ->with(['customer', 'petugas'])
            ->addSelect([
                'total_bayar' => DB::table('detail_nota')
                    ->join('barang', 'detail_nota.id_barang', '=', 'barang.id_barang')
                    ->selectRaw('COALESCE(SUM(COALESCE(NULLIF(detail_nota.subtotal, 0), detail_nota.banyaknya * barang.harga_jual)), 0)')
                    ->whereColumn('detail_nota.id_nota', 'nota.id_nota'),
            ])
            ->orderBy('id_nota')
            ->get();

        return view('nota.index', compact('notas'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('nama_customer')->get();

        return view('nota.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_nota' => ['required', 'date'],
            'id_customer' => ['required', 'exists:customer,id_customer'],
        ]);

        $nota = Nota::create([
            'tanggal_nota' => $data['tanggal_nota'],
            'id_customer' => $data['id_customer'],
            'id_petugas' => $request->session()->get('id_petugas'),
            'total_jumlah_nota' => 0,
        ]);

        return redirect()
            ->route('nota.details.index', $nota)
            ->with('success', 'Nota berhasil dibuat. Silakan tambahkan barang.');
    }

    public function edit(Nota $nota): View
    {
        $customers = Customer::orderBy('nama_customer')->get();

        return view('nota.edit', compact('nota', 'customers'));
    }

    public function update(Request $request, Nota $nota): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_nota' => ['required', 'date'],
            'id_customer' => ['required', 'exists:customer,id_customer'],
        ]);

        $nota->update([
            'tanggal_nota' => $data['tanggal_nota'],
            'id_customer' => $data['id_customer'],
            'total_jumlah_nota' => $this->calculateTotal($nota),
        ]);

        return redirect()->route('nota.index')->with('success', 'Nota berhasil diperbarui.');
    }

    public function destroy(Nota $nota): RedirectResponse
    {
        DB::transaction(function () use ($nota) {
            $lockedNota = Nota::whereKey($nota->id_nota)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedNota->detailNotas()->delete();
            $lockedNota->delete();
        });

        return redirect()->route('nota.index')->with('success', 'Nota berhasil dihapus.');
    }

    public function details(Nota $nota): View
    {
        $nota->load(['customer', 'petugas']);
        $details = $nota->detailNotas()
            ->with('barang')
            ->orderBy('id_detail_nota')
            ->get();
        $total = $this->calculateTotal($nota);

        return view('nota.details.index', compact('nota', 'details', 'total'));
    }

    public function createDetail(Nota $nota): View
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('nota.details.create', compact('nota', 'barangs'));
    }

    public function storeDetail(Request $request, Nota $nota): RedirectResponse
    {
        $data = $request->validate([
            'id_barang' => ['required', 'exists:barang,id_barang'],
            'banyaknya' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($nota, $data) {
            $lockedNota = Nota::whereKey($nota->id_nota)
                ->lockForUpdate()
                ->firstOrFail();
            $barang = Barang::whereKey($data['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();
            $quantity = (int) $data['banyaknya'];

            $lockedNota->detailNotas()->create([
                'id_barang' => $barang->id_barang,
                'banyaknya' => $quantity,
                'subtotal' => $quantity * (int) $barang->harga_jual,
            ]);

            $this->recalculateTotal($lockedNota);
        });

        return redirect()
            ->route('nota.details.index', $nota)
            ->with('success', 'Barang berhasil ditambahkan ke nota.');
    }

    public function editDetail(Nota $nota, int $detail): View
    {
        $detailNota = $nota->detailNotas()
            ->with('barang')
            ->whereKey($detail)
            ->firstOrFail();
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('nota.details.edit', compact('nota', 'detailNota', 'barangs'));
    }

    public function updateDetail(Request $request, Nota $nota, int $detail): RedirectResponse
    {
        $data = $request->validate([
            'id_barang' => ['required', 'exists:barang,id_barang'],
            'banyaknya' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($nota, $detail, $data) {
            $lockedNota = Nota::whereKey($nota->id_nota)
                ->lockForUpdate()
                ->firstOrFail();
            $detailNota = DetailNota::query()
                ->where('id_nota', $lockedNota->id_nota)
                ->whereKey($detail)
                ->firstOrFail();
            $barang = Barang::whereKey($data['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();
            $quantity = (int) $data['banyaknya'];

            $detailNota->update([
                'id_barang' => $barang->id_barang,
                'banyaknya' => $quantity,
                'subtotal' => $quantity * (int) $barang->harga_jual,
            ]);

            $this->recalculateTotal($lockedNota);
        });

        return redirect()
            ->route('nota.details.index', $nota)
            ->with('success', 'Detail nota berhasil diperbarui.');
    }

    public function destroyDetail(Nota $nota, int $detail): RedirectResponse
    {
        DB::transaction(function () use ($nota, $detail) {
            $lockedNota = Nota::whereKey($nota->id_nota)
                ->lockForUpdate()
                ->firstOrFail();

            DetailNota::query()
                ->where('id_nota', $lockedNota->id_nota)
                ->whereKey($detail)
                ->firstOrFail()
                ->delete();

            $this->recalculateTotal($lockedNota);
        });

        return redirect()
            ->route('nota.details.index', $nota)
            ->with('success', 'Barang berhasil dihapus dari nota.');
    }

    public function cetak(Nota $nota): View
    {
        $nota->load(['customer', 'petugas']);
        $details = $nota->detailNotas()
            ->with('barang')
            ->orderBy('id_detail_nota')
            ->get();
        $total = $this->calculateTotal($nota);

        return view('nota.cetak', compact('nota', 'details', 'total'));
    }

    private function recalculateTotal(Nota $nota): void
    {
        $nota->update(['total_jumlah_nota' => $this->calculateTotal($nota)]);
    }

    private function calculateTotal(Nota $nota): int
    {
        return (int) DB::table('detail_nota')
            ->join('barang', 'detail_nota.id_barang', '=', 'barang.id_barang')
            ->where('detail_nota.id_nota', $nota->id_nota)
            ->sum(DB::raw('COALESCE(NULLIF(detail_nota.subtotal, 0), detail_nota.banyaknya * barang.harga_jual)'));
    }
}
