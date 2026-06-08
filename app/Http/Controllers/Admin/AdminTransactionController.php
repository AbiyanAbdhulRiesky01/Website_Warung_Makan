<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('search') && $request->search != '') {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhere('id', $request->search);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status_pesanan', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['user', 'details.product.category'])->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
        ]);

        $transaction = Transaction::findOrFail($id);
        
        // Restore stock if transaction is cancelled
        if ($request->status_pesanan === 'Dibatalkan' && $transaction->status_pesanan !== 'Dibatalkan') {
            foreach ($transaction->details as $detail) {
                if ($detail->product) {
                    $detail->product->increment('stok', $detail->qty);
                }
            }
        }
        
        // Re-decrement stock if changed back from Cancelled
        if ($transaction->status_pesanan === 'Dibatalkan' && $request->status_pesanan !== 'Dibatalkan') {
            foreach ($transaction->details as $detail) {
                if ($detail->product) {
                    if ($detail->product->stok < $detail->qty) {
                        return redirect()->back()->with('error', 'Stok produk ' . $detail->product->nama_produk . ' tidak mencukupi untuk memulihkan pesanan ini.');
                    }
                    $detail->product->decrement('stok', $detail->qty);
                }
            }
        }

        $transaction->status_pesanan = $request->status_pesanan;
        $transaction->save();

        return redirect()->route('admin.transactions.show', $id)->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
