<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');
Route::redirect('/index', '/')->name('index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/nota', [NotaController::class, 'index'])->name('nota.index');
Route::get('/nota/create', [NotaController::class, 'create'])->name('nota.create');
Route::post('/nota', [NotaController::class, 'store'])->name('nota.store');
Route::get('/nota/{nota}/edit', [NotaController::class, 'edit'])->name('nota.edit');
Route::put('/nota/{nota}', [NotaController::class, 'update'])->name('nota.update');
Route::delete('/nota/{nota}', [NotaController::class, 'destroy'])->name('nota.destroy');
Route::get('/nota/{nota}/details', [NotaController::class, 'details'])->name('nota.details.index');
Route::get('/nota/{nota}/details/create', [NotaController::class, 'createDetail'])->name('nota.details.create');
Route::post('/nota/{nota}/details', [NotaController::class, 'storeDetail'])->name('nota.details.store');
Route::get('/nota/{nota}/details/{detail}/edit', [NotaController::class, 'editDetail'])->name('nota.details.edit');
Route::put('/nota/{nota}/details/{detail}', [NotaController::class, 'updateDetail'])->name('nota.details.update');
Route::delete('/nota/{nota}/details/{detail}', [NotaController::class, 'destroyDetail'])->name('nota.details.destroy');
Route::get('/nota/{nota}/cetak', [NotaController::class, 'cetak'])->name('nota.cetak');

Route::get('invoice/{invoice}/details', [InvoiceController::class, 'details'])->name('invoice.details.index');
Route::get('invoice/{invoice}/details/create', [InvoiceController::class, 'createDetail'])->name('invoice.details.create');
Route::post('invoice/{invoice}/details', [InvoiceController::class, 'storeDetail'])->name('invoice.details.store');
Route::get('invoice/{invoice}/details/{detail}/edit', [InvoiceController::class, 'editDetail'])->name('invoice.details.edit');
Route::put('invoice/{invoice}/details/{detail}', [InvoiceController::class, 'updateDetail'])->name('invoice.details.update');
Route::delete('invoice/{invoice}/details/{detail}', [InvoiceController::class, 'destroyDetail'])->name('invoice.details.destroy');
Route::get('invoice/{invoice}/cetak', [InvoiceController::class, 'cetak'])->name('invoice.cetak');
Route::resource('invoice', InvoiceController::class)->except(['show']);
Route::resource('barang', BarangController::class)->except(['show']);
Route::resource('customer', CustomerController::class)->except(['show']);
Route::resource('petugas', PetugasController::class)
    ->except(['show'])
    ->parameters(['petugas' => 'petugas']);
Route::resource('supplier', SupplierController::class)->except(['show']);
