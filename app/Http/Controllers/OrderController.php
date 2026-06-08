<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function history()
    {
        // Get transactions of the logged-in user
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.order_history', compact('transactions'));
    }

    public function detail($id)
    {
        // Get transaction details and ensure ownership
        $transaction = Transaction::with(['details.product'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('customer.order_detail', compact('transaction'));
    }
}
