<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $query = Transaction::where('user_id', $userId);

        if ($request->has('search') && $request->search != '') {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }

        $transactions = $query->orderBy('id', 'desc')->paginate(10);

        return view('kasir.transactions.index', compact('transactions'));
    }

    
    public function show(Transaction $transaction, Request $request)
    {
        if ($transaction->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized action. Anda hanya dapat melihat transaksi Anda sendiri.');
        }

        $transaction->load(['details.product', 'user']);

        return view('kasir.transactions.show', compact('transaction'));
    }
}
