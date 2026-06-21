<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirController extends Controller
{
    public function dashboard(Request $request)
    {
        $userId = $request->user()->id;
        $today = Carbon::today();

        $transaksiHariIni = Transaction::where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->count();

        $pendapatanHariIni = Transaction::where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->sum('total_akhir');

        $jumlahTerjualHariIni = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.user_id', $userId)
            ->whereDate('transactions.created_at', $today)
            ->sum('transaction_details.qty');

        return view('kasir.dashboard', compact(
            'transaksiHariIni',
            'pendapatanHariIni',
            'jumlahTerjualHariIni'
        ));
    }
}
