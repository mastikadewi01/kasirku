<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Admin KasirKu',
            'email' => 'admin@kasirku.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir KasirKu',
            'email' => 'kasir@kasirku.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // 2. Seed Categories
        $catMakanan = Category::create(['nama_kategori' => 'Makanan']);
        $catMinuman = Category::create(['nama_kategori' => 'Minuman']);
        $catSnack = Category::create(['nama_kategori' => 'Snack']);
        $catATK = Category::create(['nama_kategori' => 'ATK']);

        // 3. Seed Products (17 items total, satisfies minimal 15 requirement)
        // Makanan
        Product::create([
            'sku' => 'MKN-001',
            'nama_produk' => 'Nasi Goreng Spesial',
            'kategori_id' => $catMakanan->id,
            'harga' => 20000.00,
            'stok' => 15,
        ]);
        Product::create([
            'sku' => 'MKN-002',
            'nama_produk' => 'Mie Goreng Jawa',
            'kategori_id' => $catMakanan->id,
            'harga' => 18000.00,
            'stok' => 20,
        ]);
        Product::create([
            'sku' => 'MKN-003',
            'nama_produk' => 'Ayam Bakar Madu',
            'kategori_id' => $catMakanan->id,
            'harga' => 25000.00,
            'stok' => 10,
        ]);
        Product::create([
            'sku' => 'MKN-004',
            'nama_produk' => 'Sate Ayam Madura',
            'kategori_id' => $catMakanan->id,
            'harga' => 22000.00,
            'stok' => 0, // Out of stock
        ]);
        Product::create([
            'sku' => 'MKN-005',
            'nama_produk' => 'Gado-Gado Betawi',
            'kategori_id' => $catMakanan->id,
            'harga' => 15000.00,
            'stok' => 8,
        ]);

        // Minuman
        Product::create([
            'sku' => 'MNM-001',
            'nama_produk' => 'Es Teh Manis',
            'kategori_id' => $catMinuman->id,
            'harga' => 5000.00,
            'stok' => 50,
        ]);
        Product::create([
            'sku' => 'MNM-002',
            'nama_produk' => 'Es Jeruk Segar',
            'kategori_id' => $catMinuman->id,
            'harga' => 7000.00,
            'stok' => 40,
        ]);
        Product::create([
            'sku' => 'MNM-003',
            'nama_produk' => 'Kopi Susu Aren',
            'kategori_id' => $catMinuman->id,
            'harga' => 12000.00,
            'stok' => 25,
        ]);
        Product::create([
            'sku' => 'MNM-004',
            'nama_produk' => 'Jus Alpukat',
            'kategori_id' => $catMinuman->id,
            'harga' => 15000.00,
            'stok' => 12,
        ]);
        Product::create([
            'sku' => 'MNM-005',
            'nama_produk' => 'Air Mineral 600ml',
            'kategori_id' => $catMinuman->id,
            'harga' => 4000.00,
            'stok' => 100,
        ]);

        // Snack
        Product::create([
            'sku' => 'SNK-001',
            'nama_produk' => 'Keripik Singkong',
            'kategori_id' => $catSnack->id,
            'harga' => 8000.00,
            'stok' => 30,
        ]);
        Product::create([
            'sku' => 'SNK-002',
            'nama_produk' => 'Roti Bakar Cokelat',
            'kategori_id' => $catSnack->id,
            'harga' => 15000.00,
            'stok' => 5,
        ]);
        Product::create([
            'sku' => 'SNK-003',
            'nama_produk' => 'Kentang Goreng',
            'kategori_id' => $catSnack->id,
            'harga' => 12000.00,
            'stok' => 0, // Out of stock
        ]);
        Product::create([
            'sku' => 'SNK-004',
            'nama_produk' => 'Bakso Goreng',
            'kategori_id' => $catSnack->id,
            'harga' => 10000.00,
            'stok' => 18,
        ]);

        // ATK
        Product::create([
            'sku' => 'ATK-001',
            'nama_produk' => 'Buku Tulis Kiky',
            'kategori_id' => $catATK->id,
            'harga' => 6000.00,
            'stok' => 60,
        ]);
        Product::create([
            'sku' => 'ATK-002',
            'nama_produk' => 'Pulpen Pilot Black',
            'kategori_id' => $catATK->id,
            'harga' => 4000.00,
            'stok' => 80,
        ]);
        Product::create([
            'sku' => 'ATK-003',
            'nama_produk' => 'Pensil 2B Castell',
            'kategori_id' => $catATK->id,
            'harga' => 3000.00,
            'stok' => 90,
        ]);

        // 4. Seed Vouchers (4 items total)
        Voucher::create([
            'kode_voucher' => 'KASIRKUMERDEKA',
            'tipe' => 'persen',
            'nilai' => 10.00, // 10%
            'aktif' => true,
        ]);

        Voucher::create([
            'kode_voucher' => 'DISKON20K',
            'tipe' => 'nominal',
            'nilai' => 20000.00, // Rp20.000
            'aktif' => true,
        ]);

        Voucher::create([
            'kode_voucher' => 'KASIRKUHEMAT',
            'tipe' => 'persen',
            'nilai' => 5.00, // 5%
            'aktif' => true,
        ]);

        Voucher::create([
            'kode_voucher' => 'DISKON50K',
            'tipe' => 'nominal',
            'nilai' => 50000.00, // Rp50.000
            'aktif' => false, // Non-aktif
        ]);
    }
}
