<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
   
    public function index(Request $request)
    {
        $dateStr = $request->input('date', Carbon::today()->format('Y-m-d'));
        $date = Carbon::parse($dateStr);

        $jumlahTransaksi = Transaction::whereDate('created_at', $date)->count();
        $totalPendapatan = Transaction::whereDate('created_at', $date)->sum('total_akhir');
        
        $totalItemTerjual = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereDate('transactions.created_at', $date)
            ->sum('transaction_details.qty');

        $bestSellingProduct = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->select('products.nama_produk', DB::raw('SUM(transaction_details.qty) as total_qty'))
            ->whereDate('transactions.created_at', $date)
            ->groupBy('products.id', 'products.nama_produk')
            ->orderByDesc('total_qty')
            ->first();

        $produkTerlaris = $bestSellingProduct 
            ? $bestSellingProduct->nama_produk . " ({$bestSellingProduct->total_qty} pcs)"
            : 'Tidak ada transaksi';

        $transactions = Transaction::with(['user', 'details'])
            ->whereDate('created_at', $date)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.reports.index', compact(
            'dateStr',
            'jumlahTransaksi',
            'totalPendapatan',
            'totalItemTerjual',
            'produkTerlaris',
            'transactions'
        ));
    }
}
