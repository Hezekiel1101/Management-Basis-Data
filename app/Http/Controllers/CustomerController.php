<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Nota;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class CustomerController extends BaseController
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
        $customers = Customer::orderBy('id_customer')->get();

        return view('customer.index', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_customer' => ['required', 'string', 'max:100'],
        ]);

        Customer::create($data);

        return redirect()->route('customer.index')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'nama_customer' => ['required', 'string', 'max:100'],
        ]);

        $customer->update($data);

        return redirect()->route('customer.index')->with('success', 'Customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        DB::transaction(function () use ($customer) {
            Nota::where('id_customer', $customer->id_customer)
                ->update(['id_customer' => null]);

            $customer->delete();
        });

        return redirect()->route('customer.index')->with('success', 'Customer berhasil dihapus.');
    }
}
