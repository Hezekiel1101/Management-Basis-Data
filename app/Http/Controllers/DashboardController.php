<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Nota;
use App\Models\Petugas;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class DashboardController extends BaseController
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
        $totalBarang = Barang::count();
        $totalCustomer = Customer::count();
        $totalSupplier = Supplier::count();
        $totalNota = Nota::count();
        $totalInvoice = Invoice::count();
        $totalPetugas = Petugas::count();

        $totalPenjualan = (int) DB::table('detail_nota')
            ->join('barang', 'detail_nota.id_barang', '=', 'barang.id_barang')
            ->sum(DB::raw('COALESCE(NULLIF(detail_nota.subtotal, 0), detail_nota.banyaknya * barang.harga_jual)'));
        $totalPembelian = (int) DB::table('detail_invoice')
            ->leftJoin('barang', 'detail_invoice.id_barang', '=', 'barang.id_barang')
            ->sum(DB::raw('COALESCE(NULLIF(detail_invoice.amount, 0), detail_invoice.quantity * barang.harga_jual)'));
        $labaKotor = $totalPenjualan - $totalPembelian;

        $firstMonth = now('Asia/Jakarta')->startOfMonth()->subMonths(11);
        $lastMonth = now('Asia/Jakarta')->endOfMonth();
        $monthExpressionNota = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', nota.tanggal_nota)"
            : "DATE_FORMAT(nota.tanggal_nota, '%Y-%m')";
        $monthExpressionInvoice = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', invoice.tanggal)"
            : "DATE_FORMAT(invoice.tanggal, '%Y-%m')";
        $monthKeys = collect(range(0, 11))
            ->map(fn (int $offset) => $firstMonth->copy()->addMonths($offset)->format('Y-m'));

        $monthlySales = DB::table('nota')
            ->leftJoin('detail_nota', 'nota.id_nota', '=', 'detail_nota.id_nota')
            ->leftJoin('barang', 'detail_nota.id_barang', '=', 'barang.id_barang')
            ->whereBetween('nota.tanggal_nota', [$firstMonth->toDateString(), $lastMonth->toDateString()])
            ->selectRaw("$monthExpressionNota AS month_key, COALESCE(SUM(COALESCE(NULLIF(detail_nota.subtotal, 0), detail_nota.banyaknya * barang.harga_jual)), 0) AS total")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        $monthlyPurchases = DB::table('invoice')
            ->leftJoin('detail_invoice', 'invoice.id_invoice', '=', 'detail_invoice.id_invoice')
            ->leftJoin('barang', 'detail_invoice.id_barang', '=', 'barang.id_barang')
            ->whereBetween('invoice.tanggal', [$firstMonth->toDateString(), $lastMonth->toDateString()])
            ->selectRaw("$monthExpressionInvoice AS month_key, COALESCE(SUM(COALESCE(NULLIF(detail_invoice.amount, 0), detail_invoice.quantity * barang.harga_jual)), 0) AS total")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        $chartLabels = $monthKeys
            ->map(fn (string $month) => \Illuminate\Support\Carbon::parse($month . '-01')->format('M Y'))
            ->all();
        $chartPenjualan = $monthKeys
            ->map(fn (string $month) => (int) $monthlySales->get($month, 0))
            ->all();
        $chartPembelian = $monthKeys
            ->map(fn (string $month) => (int) $monthlyPurchases->get($month, 0))
            ->all();

        $donutData = [
            $totalBarang,
            $totalCustomer,
            $totalSupplier,
            $totalNota,
            $totalInvoice,
            $totalPetugas,
        ];
        $donutLabels = ['Barang', 'Customer', 'Supplier', 'Nota', 'Invoice', 'Petugas'];

        $notas = Nota::with('customer')
            ->addSelect([
                'total_sum' => DB::table('detail_nota')
                    ->join('barang', 'detail_nota.id_barang', '=', 'barang.id_barang')
                    ->selectRaw('COALESCE(SUM(COALESCE(NULLIF(detail_nota.subtotal, 0), detail_nota.banyaknya * barang.harga_jual)), 0)')
                    ->whereColumn('detail_nota.id_nota', 'nota.id_nota'),
            ])
            ->orderByDesc('id_nota')
            ->limit(5)
            ->get();

        $invoices = Invoice::with('supplier')
            ->addSelect([
                'total_sum' => DB::table('detail_invoice')
                    ->leftJoin('barang', 'detail_invoice.id_barang', '=', 'barang.id_barang')
                    ->selectRaw('COALESCE(SUM(COALESCE(NULLIF(detail_invoice.amount, 0), detail_invoice.quantity * barang.harga_jual)), 0)')
                    ->whereColumn('detail_invoice.id_invoice', 'invoice.id_invoice'),
            ])
            ->orderByDesc('id_invoice')
            ->limit(5)
            ->get();

        $namaPetugas = session('nama_petugas', 'Petugas');
        $hour = now('Asia/Jakarta')->hour;
        $greeting = $hour < 11
            ? 'Selamat pagi'
            : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

        return view('dashboard', compact(
            'totalBarang',
            'totalCustomer',
            'totalSupplier',
            'totalNota',
            'totalInvoice',
            'totalPetugas',
            'totalPenjualan',
            'totalPembelian',
            'labaKotor',
            'chartLabels',
            'chartPenjualan',
            'chartPembelian',
            'donutData',
            'donutLabels',
            'notas',
            'invoices',
            'namaPetugas',
            'greeting',
        ));
    }
}
