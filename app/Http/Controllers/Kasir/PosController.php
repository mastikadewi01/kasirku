<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Voucher;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class PosController extends Controller
{

    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        $query->where(function ($q) use ($request) {
            $q->where('nama_produk', 'like', "%{$request->search}%")
            ->orWhere('sku', 'like', "%{$request->search}%");
        });

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('kategori_id', $request->category_id);
        }

        $products = $query->orderBy('nama_produk', 'asc')->get();

        return view('kasir.pos.index', compact('categories', 'products'));
    }

    public function applyVoucher(Request $request)
    {
        $request->validate([
            'kode_voucher' => 'required|string',
            'subtotal' => 'required|numeric|gte:0',
        ]);

        $voucher = Voucher::where('kode_voucher', strtoupper($request->kode_voucher))->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher tidak ditemukan.'
            ], 404);
        }

        if (!$voucher->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah tidak aktif.'
            ], 422);
        }

        if ($request->subtotal < 100000) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum transaksi untuk menggunakan voucher adalah Rp100.000.'
            ], 422);
        }

        $diskon = 0;
        if ($voucher->tipe === 'persen') {
            $diskon = $request->subtotal * ($voucher->nilai / 100);
            if ($diskon > 50000) {
                $diskon = 50000;
            }
        } else {
            $diskon = $voucher->nilai;
            if ($diskon > $request->subtotal) {
                $diskon = $request->subtotal;
            }
        }

        return response()->json([
            'success' => true,
            'kode_voucher' => $voucher->kode_voucher,
            'tipe' => $voucher->tipe,
            'nilai' => (float)$voucher->nilai,
            'diskon' => (float)$diskon
        ]);
    }

  
    public function checkout(Request $request)
    {
        $request->validate([
            'cart_items' => 'required|json', // Array of {product_id, qty}
            'kode_voucher' => 'nullable|string',
            'uang_bayar' => 'required|numeric|gte:0',
        ]);

        $cartItems = json_decode($request->cart_items, true);

        if (empty($cartItems)) {
            return redirect()->back()->with('error', 'Keranjang belanja masih kosong.')->withInput();
        }

        try {
            $transactionResult = DB::transaction(function() use ($request, $cartItems) {
                $subtotal = 0;
                $detailsToInsert = [];
                $productsToUpdate = [];

                foreach ($cartItems as $item) {
                    $product = Product::lockForUpdate()->find($item['product_id']);
                    
                    if (!$product) {
                        throw new Exception("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                    }

                    $qty = (int) $item['qty'];

                    if ($qty < 1) {
                        throw new Exception("Jumlah kuantitas produk {$product->nama_produk} minimal 1.");
                    }

                    if ($qty > $product->stok) {
                        throw new Exception("Stok produk {$product->nama_produk} tidak mencukupi. (Stok tersedia: {$product->stok}, diminta: {$qty}).");
                    }

                    $itemSubtotal = $product->harga * $qty;
                    $subtotal += $itemSubtotal;

                    $detailsToInsert[] = [
                        'product_id' => $product->id,
                        'harga' => $product->harga,
                        'qty' => $qty,
                        'subtotal' => $itemSubtotal
                    ];

                    $productsToUpdate[] = [
                        'model' => $product,
                        'new_stok' => $product->stok - $qty
                    ];
                }

                $diskon = 0;
                if ($request->filled('kode_voucher')) {
                    $voucher = Voucher::where('kode_voucher', strtoupper($request->kode_voucher))->lockForUpdate()->first();
                    
                    if (!$voucher) {
                        throw new Exception("Voucher tidak ditemukan.");
                    }
                    if (!$voucher->aktif) {
                        throw new Exception("Voucher sudah tidak aktif.");
                    }
                    if ($subtotal < 100000) {
                        throw new Exception("Minimum transaksi Rp100.000 untuk menggunakan voucher.");
                    }

                    if ($voucher->tipe === 'persen') {
                        $diskon = $subtotal * ($voucher->nilai / 100);
                        if ($diskon > 50000) {
                            $diskon = 50000;
                        }
                    } else {
                        $diskon = $voucher->nilai;
                        if ($diskon > $subtotal) {
                            $diskon = $subtotal;
                        }
                    }
                }

                $ppnInputTotal = $subtotal - $diskon;
                $ppn = $ppnInputTotal * 0.11; // 11% PPN
                $totalAkhir = $ppnInputTotal + $ppn;

                $uangBayar = (float) $request->uang_bayar;
                if ($uangBayar < $totalAkhir) {
                    throw new Exception("Pembayaran kurang. Total harus dibayar: Rp " . number_format($totalAkhir, 0, ',', '.'));
                }

                $kembalian = $uangBayar - $totalAkhir;

                $todayStr = Carbon::today()->format('Ymd');
                $lastTransaction = Transaction::where('invoice_number', 'like', "INV-{$todayStr}-%")
                    ->orderBy('id', 'desc')
                    ->lockForUpdate()
                    ->first();

                $nextNumber = 1;
                if ($lastTransaction) {
                    $parts = explode('-', $lastTransaction->invoice_number);
                    $lastSeq = (int) end($parts);
                    $nextNumber = $lastSeq + 1;
                }
                $invoiceNumber = "INV-{$todayStr}-" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => $request->user()->id,
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'ppn' => $ppn,
                    'total_akhir' => $totalAkhir,
                    'uang_bayar' => $uangBayar,
                    'kembalian' => $kembalian,
                ]);

                foreach ($detailsToInsert as $detail) {
                    $transaction->details()->create($detail);
                }

                foreach ($productsToUpdate as $update) {
                    $update['model']->update(['stok' => $update['new_stok']]);
                }

                return $transaction;
            });

            return redirect()->route('kasir.transactions.show', $transactionResult->id)
                ->with('success', "Checkout Berhasil! Invoice: {$transactionResult->invoice_number}");

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }
}
