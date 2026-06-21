<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'details']);

        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->orderBy('id', 'desc')->paginate(15);

        $kasirs = \App\Models\User::where('role', 'kasir')->orderBy('name')->get();

        return view('admin.transactions.index', compact('transactions', 'kasirs'));
    }

    
    public function show(Transaction $transaction)
    {
        $transaction->load(['details.product', 'user']);
        return view('admin.transactions.show', compact('transaction'));
    }
}
