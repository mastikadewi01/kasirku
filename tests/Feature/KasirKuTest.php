<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Voucher;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirKuTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $kasir;
    protected Category $category;
    protected Product $product;
    protected Voucher $voucherPercent;
    protected Voucher $voucherNominal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->kasir = User::create([
            'name' => 'Kasir User',
            'email' => 'kasir@test.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
        ]);

        $this->category = Category::create(['nama_kategori' => 'Snack']);

        $this->product = Product::create([
            'sku' => 'SNK-999',
            'nama_produk' => 'Chiki Taro',
            'kategori_id' => $this->category->id,
            'harga' => 10000.00,
            'stok' => 20,
        ]);

        $this->voucherPercent = Voucher::create([
            'kode_voucher' => 'DISKON10',
            'tipe' => 'persen',
            'nilai' => 10.00,
            'aktif' => true,
        ]);

        $this->voucherNominal = Voucher::create([
            'kode_voucher' => 'POTONG20K',
            'tipe' => 'nominal',
            'nilai' => 20000.00,
            'aktif' => true,
        ]);
    }

    public function test_guest_cannot_access_dashboards()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/kasir/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_admin_dashboard_but_not_cashier_dashboard()
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);

        $response = $this->get('/kasir/dashboard');
        $response->assertRedirect('/admin/dashboard');
    }

    public function test_cashier_can_access_cashier_dashboard_but_not_admin_dashboard()
    {
        $this->actingAs($this->kasir);

        $response = $this->get('/kasir/dashboard');
        $response->assertStatus(200);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_voucher_validation_threshold()
    {
        $this->actingAs($this->kasir);

        // Subtotal below 100k
        $response = $this->postJson('/kasir/pos/apply-voucher', [
            'kode_voucher' => 'DISKON10',
            'subtotal' => 80000,
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['success' => false]);
    }

    public function test_voucher_validation_success_and_capping()
    {
        $this->actingAs($this->kasir);

        // Subtotal >= 100k, percent discount 10% on 600k = 60k, capped at 50k
        $response = $this->postJson('/kasir/pos/apply-voucher', [
            'kode_voucher' => 'DISKON10',
            'subtotal' => 600000,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'success' => true,
            'diskon' => 50000.00,
        ]);

        // Nominal discount
        $response = $this->postJson('/kasir/pos/apply-voucher', [
            'kode_voucher' => 'POTONG20K',
            'subtotal' => 150000,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'success' => true,
            'diskon' => 20000.00,
        ]);
    }

    public function test_checkout_transaction_success_and_stock_reduction()
    {
        $this->actingAs($this->kasir);

        $cart = [
            ['product_id' => $this->product->id, 'qty' => 5]
        ];

        // Total: 5 * 10k = 50k subtotal. No discount.
        // PPN: 11% of 50k = 5.5k. Total: 55.5k.
        // Payment: 60k. Change: 4.5k.
        $response = $this->post('/kasir/pos/checkout', [
            'cart_items' => json_encode($cart),
            'uang_bayar' => 60000,
        ]);

        $response->assertRedirect();
        
        // Assert transaction saved
        $this->assertDatabaseHas('transactions', [
            'subtotal' => 50000.00,
            'diskon' => 0.00,
            'ppn' => 5500.00,
            'total_akhir' => 55500.00,
            'uang_bayar' => 60000.00,
            'kembalian' => 4500.00,
        ]);

        // Assert stock decremented
        $this->product->refresh();
        $this->assertEquals(15, $this->product->stok);
    }

    public function test_checkout_fails_on_insufficient_payment()
    {
        $this->actingAs($this->kasir);

        $cart = [
            ['product_id' => $this->product->id, 'qty' => 5]
        ];

        // Total Akhir: 55.5k. Uang bayar: 50k (insufficient).
        $response = $this->post('/kasir/pos/checkout', [
            'cart_items' => json_encode($cart),
            'uang_bayar' => 50000,
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, Transaction::count());

        $this->product->refresh();
        $this->assertEquals(20, $this->product->stok);
    }

    public function test_checkout_fails_on_insufficient_stock()
    {
        $this->actingAs($this->kasir);

        $cart = [
            ['product_id' => $this->product->id, 'qty' => 25] // Exceeds stock (20)
        ];

        $response = $this->post('/kasir/pos/checkout', [
            'cart_items' => json_encode($cart),
            'uang_bayar' => 300000,
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, Transaction::count());
        
        $this->product->refresh();
        $this->assertEquals(20, $this->product->stok);
    }
}
