<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('customer.cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->qty;

        // Check if there is enough stock
        if ($product->stok < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi! Sisa stok: ' . $product->stok);
        }

        $cart = session()->get('cart', []);

        // If product already in cart, update qty
        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['qty'] + $qty;
            if ($product->stok < $newQty) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk jumlah ini! Sisa stok: ' . $product->stok);
            }
            $cart[$product->id]['qty'] = $newQty;
        } else {
            // Add new item
            $cart[$product->id] = [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'qty' => $qty,
                'gambar' => $product->gambar,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', $product->nama_produk . ' berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);
        $qty = $request->qty;

        if ($product->stok < $qty) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi! Sisa stok: ' . $product->stok
            ], 400);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
            session()->put('cart', $cart);

            $subtotal = $cart[$id]['harga'] * $qty;
            
            // Calculate new total
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['harga'] * $item['qty'];
            }

            return response()->json([
                'success' => true,
                'subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                'total' => 'Rp ' . number_format($total, 0, ',', '.'),
                'message' => 'Keranjang berhasil diperbarui'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produk tidak ditemukan di keranjang'
        ], 404);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Menu berhasil dihapus dari keranjang!');
        }

        return redirect()->back()->with('error', 'Menu tidak ditemukan di keranjang.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('customer.checkout', compact('cart', 'total'));
    }

    public function storeOrder(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Keranjang belanja Anda kosong!');
        }

        // Start Transaction
        DB::beginTransaction();

        try {
            $total = 0;
            
            // 1. Verify stock for all items first
            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->find($id);
                if (!$product || $product->stok < $item['qty']) {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'Stok produk ' . ($product ? $product->nama_produk : 'makanan') . ' mendadak tidak mencukupi. Silakan sesuaikan keranjang.');
                }
                $total += $item['harga'] * $item['qty'];
            }

            // 2. Create Transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'tanggal_transaksi' => now(),
                'total_harga' => $total,
                'status_pesanan' => 'Pending',
            ]);

            // 3. Create Transaction Details and Decrement Stock
            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                
                $subtotal = $item['harga'] * $item['qty'];
                
                TransactionDetail::create([
                    'transaksi_id' => $transaction->id,
                    'produk_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $subtotal,
                ]);

                // Decrement stock
                $product->decrement('stok', $item['qty']);
            }

            DB::commit();

            // Clear Cart
            session()->forget('cart');

            return redirect()->route('order.history')->with('success', 'Pesanan Anda berhasil dibuat! Silakan tunggu konfirmasi admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}
