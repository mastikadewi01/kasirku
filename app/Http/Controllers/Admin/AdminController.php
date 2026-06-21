<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Voucher;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{

    public function dashboard()
    {
        $totalProduk = Product::count();
        $totalStok = Product::sum('stok');
        $totalVoucher = Voucher::count();
        
        $today = Carbon::today();
        $totalTransaksiHariIni = Transaction::whereDate('created_at', $today)->count();
        $pendapatanHariIni = Transaction::whereDate('created_at', $today)->sum('total_akhir');

        $salesData = [];
        $salesLabels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Transaction::whereDate('created_at', $date->format('Y-m-d'))->sum('total_akhir');
            
            $salesData[] = (float) $revenue;
            $salesLabels[] = $date->format('d M Y');
        }

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalStok',
            'totalVoucher',
            'totalTransaksiHariIni',
            'pendapatanHariIni',
            'salesData',
            'salesLabels'
        ));
    }
}
