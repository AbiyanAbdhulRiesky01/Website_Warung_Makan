<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalSales = Transaction::where('status_pesanan', 'Selesai')->sum('total_harga');
        $totalOrders = Transaction::count();
        $totalProducts = Product::count();
        $totalUsers = User::where('role', 'customer')->count();

        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders',
            'totalProducts',
            'totalUsers',
            'recentTransactions'
        ));
    }
}
