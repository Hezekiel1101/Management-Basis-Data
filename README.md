# Sistem Informasi Manajemen & Transaksi — PT. Arsenio Jaya Abadi

Aplikasi web manajemen operasional dan transaksi untuk **PT. Arsenio Jaya Abadi** yang telah dimigrasikan dari PHP Native prosedural ke **Laravel 12** dengan arsitektur **MVC (Model–View–Controller)**.

Aplikasi ini dirancang untuk mempermudah pengelolaan master data, pencatatan transaksi **Master-Detail** (Nota Penjualan & Invoice Pembelian), pemantauan ringkasan keuangan di dashboard, serta pencetakan dokumen siap *print* atau PDF.

---

## ✨ Fitur Utama

- **Autentikasi & Manajemen Sesi:** Sistem login/logout berbasis sesi (`id_petugas`) yang melindungi seluruh halaman internal.
- **Dashboard Interaktif:** Ringkasan real-time Total Penjualan, Total Pembelian, Rugi Kotor, jumlah entitas, grafik perbandingan bulanan, serta tabel Nota & Invoice terbaru.
- **CRUD Master Data:** Pengelolaan data **Petugas**, **Supplier**, **Customer**, dan **Barang**.
- **Transaksi Master-Detail:**
  - **Nota Penjualan** (terhubung ke data Customer & detail barang).
  - **Invoice Pembelian** (terhubung ke data Supplier & detail barang).
  - Perhitungan total bayar otomatis dari tabel detail agar nominal selalu sinkron di seluruh halaman.
- **Cetak Dokumen (Print / Save as PDF):** Tampilan cetak khusus menggunakan `@media print` yang rapi dan bebas dari elemen navigasi web:
  - Format **Nota** dengan tabel berbingkai penuh dan area tanda tangan.
  - Format **Invoice** 10 baris tetap dengan header biru (`#1f6eb5`), kolom terbilang, dan area tanda tangan.
- **Antarmuka Modern & Responsif:** Desain seragam dengan tema biru tua (`#072448`), layout modular menggunakan Laravel Blade (`@extends` & `@yield`), serta tabel yang rapi di berbagai ukuran layar.

---

## 🛠️ Tech Stack

- **Framework:** Laravel 12
- **Bahasa Pemrograman:** PHP 8.2+
- **Frontend:** Laravel Blade, HTML5, CSS3, JavaScript
- **Database:** MySQL (via XAMPP)
- **Web Server Lokal:** Apache / Artisan Serve

---

## ⚙️ Cara Menjalankan Secara Lokal

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/Hezekiel1101/nama-repo-kamu.git](https://github.com/Hezekiel1101/nama-repo-kamu.git)
   cd arseniojayaabadi
