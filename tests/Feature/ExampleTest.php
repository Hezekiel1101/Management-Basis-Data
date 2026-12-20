<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guest_visiting_root_sees_the_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Katalog Komoditas')
            ->assertSee(route('login'), false);

    }

    public function test_index_url_redirects_to_the_application_home(): void
    {
        $this->get('/index')->assertRedirect(route('home'));
    }

    public function test_dashboard_redirects_guest_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_guest_requests_for_protected_modules_are_redirected_to_login(): void
    {
        foreach (['/dashboard', '/barang', '/customer', '/petugas', '/supplier', '/nota', '/invoice'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Gunakan kredensial petugas untuk mengamankan data enkripsi.')
            ->assertSee('Masukkan username petugas')
            ->assertSee('Masukkan password')
            ->assertSee('Otomatisasi')
            ->assertSee('Nota Penjualan')
            ->assertSee('Invoice & Supplier')
            ->assertSee('Stok Barang')
            ->assertSee('Kembali ke halaman utama')
            ->assertSee('All Rights Reserved.')
            ->assertSee('id="passwordToggle"', false)
            ->assertSee('action="' . route('login.store') . '"', false)
            ->assertSee(route('home'), false);
    }

    public function test_logged_in_user_visiting_root_sees_the_landing_page(): void
    {
        $this->withSession(['id_petugas' => 1])->get('/')
            ->assertOk()
            ->assertSee('Katalog Komoditas');
    }

    public function test_logout_clears_the_legacy_login_session(): void
    {
        $this->withSession(['id_petugas' => 1, 'nama_petugas' => 'Petugas'])
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionMissing('id_petugas')
            ->assertSessionHas('status');
    }

    public function test_valid_legacy_credentials_start_a_session_and_upgrade_the_password(): void
    {
        Schema::create('petugas', function (Blueprint $table): void {
            $table->increments('id_petugas');
            $table->string('nama_petugas')->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
        });

        $plainPassword = 'temporary-test-password';
        DB::table('petugas')->insert([
            'nama_petugas' => 'Test Petugas',
            'username' => 'test-user',
            'password' => $plainPassword,
        ]);

        $this->post('/login', [
            'username' => 'test-user',
            'password' => $plainPassword,
        ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('id_petugas', 1)
            ->assertSessionHas('nama_petugas', 'Test Petugas');

        $this->get('/login')->assertRedirect(route('dashboard'));

        $storedPassword = (string) DB::table('petugas')->where('id_petugas', 1)->value('password');
        $this->assertTrue(Hash::check($plainPassword, $storedPassword));
    }

    public function test_edit_forms_and_updates_use_each_modules_primary_key_and_fields(): void
    {
        Schema::create('barang', function (Blueprint $table): void {
            $table->increments('id_barang');
            $table->string('nama_barang');
            $table->string('satuan');
            $table->integer('harga_beli');
            $table->integer('harga_jual');
            $table->text('keterangan')->nullable();
        });
        Schema::create('customer', function (Blueprint $table): void {
            $table->increments('id_customer');
            $table->string('nama_customer');
        });
        Schema::create('supplier', function (Blueprint $table): void {
            $table->increments('id_supplier');
            $table->string('nama_supplier');
            $table->text('alamat');
            $table->string('nomor_telepon', 20);
            $table->string('email', 100);
        });
        Schema::create('petugas', function (Blueprint $table): void {
            $table->increments('id_petugas');
            $table->string('nama_petugas');
            $table->string('username')->nullable();
            $table->string('password')->nullable();
        });
        Schema::create('invoice', function (Blueprint $table): void {
            $table->increments('id_invoice');
            $table->string('no_invoice');
            $table->date('tanggal');
            $table->date('jatuh_tempo');
            $table->string('payment');
            $table->integer('total')->default(0);
            $table->integer('id_supplier');
            $table->integer('id_petugas')->nullable();
        });
        Schema::create('nota', function (Blueprint $table): void {
            $table->increments('id_nota');
            $table->date('tanggal_nota');
            $table->integer('total_jumlah_nota')->default(0);
            $table->integer('id_customer')->nullable();
            $table->integer('id_petugas')->nullable();
        });
        Schema::create('detail_nota', function (Blueprint $table): void {
            $table->increments('id_detail_nota');
            $table->integer('id_nota');
            $table->integer('id_barang');
            $table->integer('banyaknya');
            $table->integer('subtotal');
        });
        Schema::create('detail_invoice', function (Blueprint $table): void {
            $table->increments('id_detail_invoice');
            $table->integer('id_invoice')->nullable();
            $table->integer('id_barang')->nullable();
            $table->integer('quantity')->nullable();
            $table->integer('amount')->nullable();
        });

        DB::table('barang')->insert([
            'id_barang' => 7,
            'nama_barang' => 'Barang Lama',
            'satuan' => 'Pcs',
            'harga_beli' => 1000,
            'harga_jual' => 1500,
        ]);
        DB::table('customer')->insert(['id_customer' => 8, 'nama_customer' => 'Customer Lama']);
        DB::table('supplier')->insert([
            'id_supplier' => 9,
            'nama_supplier' => 'Supplier Lama',
            'alamat' => 'Alamat Lama',
            'nomor_telepon' => '0800000000',
            'email' => 'lama@example.test',
        ]);
        DB::table('petugas')->insert(['id_petugas' => 10, 'nama_petugas' => 'Petugas Lama']);
        DB::table('invoice')->insert([
            'id_invoice' => 11,
            'no_invoice' => 'INV-LAMA',
            'tanggal' => '2026-01-01',
            'jatuh_tempo' => '2026-01-15',
            'payment' => 'Transfer',
            'id_supplier' => 9,
            'id_petugas' => 10,
        ]);
        DB::table('nota')->insert([
            'id_nota' => 12,
            'tanggal_nota' => '2026-01-02',
            'id_customer' => 8,
            'id_petugas' => 10,
        ]);

        $this->withSession(['id_petugas' => 10]);
        $editForms = [
            [route('barang.edit', 7), route('barang.update', 7), ['name="nama_barang"', 'name="harga_beli"', 'name="harga_jual"']],
            [route('customer.edit', 8), route('customer.update', 8), ['name="nama_customer"']],
            [route('supplier.edit', 9), route('supplier.update', 9), ['name="nama_supplier"', 'name="alamat"', 'name="nomor_telepon"', 'name="email"']],
            [route('petugas.edit', 10), route('petugas.update', 10), ['name="nama_petugas"']],
            [route('invoice.edit', 11), route('invoice.update', 11), ['name="no_invoice"', 'name="tanggal"', 'name="jatuh_tempo"', 'name="payment"', 'name="id_supplier"']],
            [route('nota.edit', 12), route('nota.update', 12), ['name="tanggal_nota"', 'name="id_customer"']],
        ];

        foreach ($editForms as [$editUrl, $updateUrl, $fields]) {
            $response = $this->get($editUrl)
                ->assertOk()
                ->assertSee('action="' . $updateUrl . '"', false)
                ->assertSee('name="_token"', false)
                ->assertSee('name="_method" value="PUT"', false);

            foreach ($fields as $field) {
                $response->assertSee($field, false);
            }
        }

        $this->put(route('barang.update', 7), [
            'nama_barang' => 'Barang Baru',
            'satuan' => 'Box',
            'harga_beli' => 2000,
            'harga_jual' => 3000,
            'keterangan' => 'Diperbarui',
        ])->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang', ['id_barang' => 7, 'nama_barang' => 'Barang Baru', 'harga_jual' => 3000]);

        $this->put(route('customer.update', 8), ['nama_customer' => 'Customer Baru'])
            ->assertRedirect(route('customer.index'));
        $this->assertDatabaseHas('customer', ['id_customer' => 8, 'nama_customer' => 'Customer Baru']);

        $this->put(route('supplier.update', 9), [
            'nama_supplier' => 'Supplier Baru',
            'alamat' => 'Alamat Baru',
            'nomor_telepon' => '0811111111',
            'email' => 'baru@example.test',
        ])->assertRedirect(route('supplier.index'));
        $this->assertDatabaseHas('supplier', ['id_supplier' => 9, 'nama_supplier' => 'Supplier Baru']);

        $this->put(route('petugas.update', 10), ['nama_petugas' => 'Petugas Baru'])
            ->assertRedirect(route('petugas.index'));
        $this->assertDatabaseHas('petugas', ['id_petugas' => 10, 'nama_petugas' => 'Petugas Baru']);

        $this->put(route('invoice.update', 11), [
            'no_invoice' => 'INV-BARU',
            'tanggal' => '2026-02-01',
            'jatuh_tempo' => '2026-02-15',
            'payment' => 'Tunai',
            'id_supplier' => 9,
        ])->assertRedirect(route('invoice.index'));
        $this->assertDatabaseHas('invoice', ['id_invoice' => 11, 'no_invoice' => 'INV-BARU', 'payment' => 'Tunai']);

        $this->put(route('nota.update', 12), [
            'tanggal_nota' => '2026-02-02',
            'id_customer' => 8,
        ])->assertRedirect(route('nota.index'));
        $this->assertDatabaseHas('nota', ['id_nota' => 12, 'tanggal_nota' => '2026-02-02', 'id_customer' => 8]);

        DB::table('barang')->insert([
            'id_barang' => 17,
            'nama_barang' => 'Barang Baru Lagi',
            'satuan' => 'Pcs',
            'harga_beli' => 1000,
            'harga_jual' => 1500,
        ]);
        DB::table('customer')->insert(['id_customer' => 18, 'nama_customer' => 'Customer Baru Lagi']);
        DB::table('supplier')->insert([
            'id_supplier' => 19,
            'nama_supplier' => 'Supplier Baru Lagi',
            'alamat' => 'Alamat Baru',
            'nomor_telepon' => '0822222222',
            'email' => 'supplier-baru@example.test',
        ]);
        DB::table('petugas')->insert(['id_petugas' => 20, 'nama_petugas' => 'Petugas Baru Lagi']);
        DB::table('invoice')->insert([
            'id_invoice' => 21,
            'no_invoice' => 'INV-BARU-LAGI',
            'tanggal' => '2026-03-01',
            'jatuh_tempo' => '2026-03-15',
            'payment' => 'Transfer',
            'id_supplier' => 19,
            'id_petugas' => 20,
        ]);
        DB::table('nota')->insert([
            'id_nota' => 22,
            'tanggal_nota' => '2026-03-02',
            'id_customer' => 18,
            'id_petugas' => 20,
        ]);

        $this->get(route('barang.index'))
            ->assertOk()
            ->assertSeeInOrder(['<td>1</td>', 'Barang Baru', '<td>2</td>', 'Barang Baru Lagi'], false);
        $this->get(route('customer.index'))
            ->assertOk()
            ->assertSeeInOrder(['<td>1</td>', 'Customer Baru</td>', '<td>2</td>', 'Customer Baru Lagi'], false);
        $this->get(route('supplier.index'))
            ->assertOk()
            ->assertSeeInOrder(['<td>1</td>', 'Supplier Baru</td>', '<td>2</td>', 'Supplier Baru Lagi'], false);
        $this->get(route('petugas.index'))
            ->assertOk()
            ->assertSeeInOrder(['<td>1</td>', 'Petugas Baru</td>', '<td>2</td>', 'Petugas Baru Lagi'], false);
        $this->get(route('invoice.index'))
            ->assertOk()
            ->assertSeeInOrder(['INV-BARU</td>', 'INV-BARU-LAGI</td>'], false);
        $this->get(route('nota.index'))
            ->assertOk()
            ->assertSeeInOrder(['Customer Baru</td>', 'Customer Baru Lagi</td>'], false);
    }

    public function test_invoice_and_nota_totals_and_auto_increment_sequences_stay_consistent(): void
    {
        Schema::create('barang', function (Blueprint $table): void {
            $table->increments('id_barang');
            $table->string('nama_barang');
            $table->integer('harga_jual');
        });
        Schema::create('customer', function (Blueprint $table): void {
            $table->increments('id_customer');
            $table->string('nama_customer');
        });
        Schema::create('supplier', function (Blueprint $table): void {
            $table->increments('id_supplier');
            $table->string('nama_supplier');
            $table->string('alamat')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('email')->nullable();
        });
        Schema::create('petugas', function (Blueprint $table): void {
            $table->increments('id_petugas');
            $table->string('nama_petugas');
        });
        Schema::create('nota', function (Blueprint $table): void {
            $table->increments('id_nota');
            $table->date('tanggal_nota');
            $table->integer('total_jumlah_nota')->default(0);
            $table->integer('id_customer')->nullable();
            $table->integer('id_petugas')->nullable();
        });
        Schema::create('detail_nota', function (Blueprint $table): void {
            $table->increments('id_detail_nota');
            $table->integer('id_nota');
            $table->integer('id_barang');
            $table->integer('banyaknya');
            $table->integer('subtotal')->nullable();
        });
        Schema::create('invoice', function (Blueprint $table): void {
            $table->increments('id_invoice');
            $table->string('no_invoice');
            $table->date('tanggal');
            $table->date('jatuh_tempo');
            $table->string('payment');
            $table->integer('total')->default(0);
            $table->integer('id_supplier');
            $table->integer('id_petugas')->nullable();
        });
        Schema::create('detail_invoice', function (Blueprint $table): void {
            $table->increments('id_detail_invoice');
            $table->integer('id_invoice');
            $table->integer('id_barang');
            $table->integer('quantity');
            $table->integer('amount')->nullable();
        });

        $today = now('Asia/Jakarta')->toDateString();
        DB::table('barang')->insert(['id_barang' => 1, 'nama_barang' => 'Barang', 'harga_jual' => 1500]);
        DB::table('customer')->insert(['id_customer' => 1, 'nama_customer' => 'Customer']);
        DB::table('supplier')->insert(['id_supplier' => 1, 'nama_supplier' => 'Supplier']);
        DB::table('petugas')->insert(['id_petugas' => 1, 'nama_petugas' => 'Petugas']);
        DB::table('nota')->insert([
            'id_nota' => 1,
            'tanggal_nota' => $today,
            'total_jumlah_nota' => 0,
            'id_customer' => 1,
            'id_petugas' => 1,
        ]);
        DB::table('detail_nota')->insert([
            'id_nota' => 1,
            'id_barang' => 1,
            'banyaknya' => 2,
            'subtotal' => 0,
        ]);
        DB::table('invoice')->insert([
            'id_invoice' => 1,
            'no_invoice' => 'INV-001',
            'tanggal' => $today,
            'jatuh_tempo' => $today,
            'payment' => 'Transfer',
            'total' => 0,
            'id_supplier' => 1,
            'id_petugas' => 1,
        ]);
        DB::table('detail_invoice')->insert([
            'id_invoice' => 1,
            'id_barang' => 1,
            'quantity' => 3,
            'amount' => 0,
        ]);

        $this->withSession(['id_petugas' => 1]);

        $this->get(route('invoice.index'))->assertOk()->assertSee('Rp 4.500');
        $this->get(route('invoice.details.index', 1))->assertOk()->assertSee('Rp 4.500');
        $invoicePrint = $this->get(route('invoice.cetak', 1))
            ->assertOk()
            ->assertSee('No Invoice')
            ->assertSee('Terbilang:')
            ->assertSee('Rp 4.500')
            ->assertSee('#1')
            ->assertDontSee('sidebar');
        $this->assertSame(45, substr_count($invoicePrint->getContent(), '<td>&nbsp;</td>'));
        $this->get(route('nota.index'))->assertOk()->assertSee('Rp 3.000');
        $this->get(route('nota.details.index', 1))->assertOk()->assertSee('Rp 3.000');
        $this->get(route('nota.cetak', 1))
            ->assertOk()
            ->assertSee('Tuan/Toko')
            ->assertSee('NOTA NO. 1')
            ->assertSee('Jumlah Rp. 3.000')
            ->assertDontSee('sidebar');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 3.000')
            ->assertSee('Rp 4.500')
            ->assertDontSee('Rp 0');

        $this->post(route('invoice.details.store', 1), ['id_barang' => 1, 'quantity' => 2])
            ->assertRedirect(route('invoice.details.index', 1));
        $this->assertDatabaseHas('invoice', ['id_invoice' => 1, 'total' => 7500]);

        $this->put(route('invoice.details.update', [1, 2]), ['id_barang' => 1, 'quantity' => 1])
            ->assertRedirect(route('invoice.details.index', 1));
        $this->assertDatabaseHas('invoice', ['id_invoice' => 1, 'total' => 6000]);

        $this->delete(route('invoice.details.destroy', [1, 2]))
            ->assertRedirect(route('invoice.details.index', 1));
        $this->assertDatabaseHas('invoice', ['id_invoice' => 1, 'total' => 4500]);

        $invoiceInput = [
            'no_invoice' => 'INV-002',
            'tanggal' => $today,
            'jatuh_tempo' => $today,
            'payment' => 'Tunai',
            'id_supplier' => 1,
        ];
        $this->post(route('invoice.store'), $invoiceInput)
            ->assertRedirect(route('invoice.details.index', 2));
        $this->delete(route('invoice.destroy', 2))->assertRedirect(route('invoice.index'));
        $this->post(route('invoice.store'), array_merge($invoiceInput, ['no_invoice' => 'INV-003']))
            ->assertRedirect(route('invoice.details.index', 3));

        $notaInput = ['tanggal_nota' => $today, 'id_customer' => 1];
        $this->post(route('nota.store'), $notaInput)
            ->assertRedirect(route('nota.details.index', 2));
        $this->delete(route('nota.destroy', 2))->assertRedirect(route('nota.index'));
        $this->post(route('nota.store'), $notaInput)
            ->assertRedirect(route('nota.details.index', 3));
    }

    public function test_authenticated_user_can_open_the_nota_list(): void
    {
        Schema::create('customer', function (Blueprint $table): void {
            $table->increments('id_customer');
            $table->string('nama_customer')->nullable();
            $table->string('alamat')->nullable();
            $table->string('nomor_telepon')->nullable();
        });
        Schema::create('petugas', function (Blueprint $table): void {
            $table->increments('id_petugas');
            $table->string('nama_petugas')->nullable();
        });
        Schema::create('barang', function (Blueprint $table): void {
            $table->increments('id_barang');
            $table->string('nama_barang')->nullable();
            $table->integer('harga_jual')->nullable();
        });
        Schema::create('nota', function (Blueprint $table): void {
            $table->increments('id_nota');
            $table->date('tanggal_nota')->nullable();
            $table->integer('total_jumlah_nota')->nullable();
            $table->integer('id_customer')->nullable();
            $table->integer('id_petugas')->nullable();
        });
        Schema::create('detail_nota', function (Blueprint $table): void {
            $table->increments('id_detail_nota');
            $table->integer('id_nota')->nullable();
            $table->integer('id_barang')->nullable();
            $table->integer('banyaknya')->nullable();
            $table->integer('subtotal')->nullable();
        });
        DB::table('customer')->insert(['id_customer' => 1, 'nama_customer' => 'Test Customer']);
        DB::table('petugas')->insert(['id_petugas' => 1, 'nama_petugas' => 'Test Petugas']);
        DB::table('barang')->insert([
            'id_barang' => 1,
            'nama_barang' => 'Test Barang',
            'harga_jual' => 2500,
        ]);
        DB::table('nota')->insert([
            'id_nota' => 1,
            'tanggal_nota' => '2026-12-20',
            'id_customer' => 1,
            'id_petugas' => 1,
        ]);
        DB::table('detail_nota')->insert([
            'id_nota' => 1,
            'id_barang' => 1,
            'banyaknya' => 2,
        ]);

        $this->withSession(['id_petugas' => 1])
            ->get('/nota')
            ->assertOk()
            ->assertSee('Test Customer')
            ->assertSee('Test Petugas')
            ->assertSee('Rp 5.000')
            ->assertSee('+ Tambah Nota')
            ->assertSee(route('nota.create'), false)
            ->assertSee(route('nota.details.index', 1), false)
            ->assertSee(route('nota.edit', 1), false)
            ->assertSee(route('nota.cetak', 1), false)
            ->assertSee(route('nota.destroy', 1), false);

        $this->post(route('nota.details.store', 1), [
            'id_barang' => 1,
            'banyaknya' => 3,
        ])->assertRedirect(route('nota.details.index', 1));

        $this->assertSame(12500, (int) DB::table('nota')->where('id_nota', 1)->value('total_jumlah_nota'));
        $this->assertSame(7500, (int) DB::table('detail_nota')->where('id_detail_nota', 2)->value('subtotal'));

        $this->get(route('nota.details.index', 1))
            ->assertOk()
            ->assertSee('Test Barang')
            ->assertSee('Rp 12.500');

        $this->get(route('nota.details.edit', [1, 2]))->assertOk();
        $this->get(route('nota.cetak', 1))
            ->assertOk()
            ->assertSee('NOTA NO. 1')
            ->assertSee('Jumlah Rp. 12.500')
            ->assertDontSee('sidebar');
        $this->get(route('nota.create'))->assertOk()->assertSee('Tambah Nota');
        $this->get(route('nota.edit', 1))->assertOk()->assertSee('Ubah Nota');

        $this->put(route('nota.details.update', [1, 2]), [
            'id_barang' => 1,
            'banyaknya' => 4,
        ])->assertRedirect(route('nota.details.index', 1));

        $this->assertSame(15000, (int) DB::table('nota')->where('id_nota', 1)->value('total_jumlah_nota'));

        $this->delete(route('nota.details.destroy', [1, 2]))
            ->assertRedirect(route('nota.details.index', 1));

        $this->assertSame(5000, (int) DB::table('nota')->where('id_nota', 1)->value('total_jumlah_nota'));
    }
}
