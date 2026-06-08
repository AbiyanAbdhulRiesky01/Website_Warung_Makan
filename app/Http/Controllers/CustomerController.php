<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function home()
    {
        // Get all categories
        $categories = Category::all();

        // Get 4 featured products (we can take ones with custom images first)
        $featuredProducts = Product::with('category')
            ->orderByRaw('gambar IS NULL ASC') // products with images first
            ->take(4)
            ->get();

        return view('customer.home', compact('categories', 'featuredProducts'));
    }

    public function menu(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        // Apply Category Filter
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Apply Search Filter
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(8)->withQueryString();

        return view('customer.menu', compact('categories', 'products'));
    }

    public function productDetail($id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        // Return JSON for AJAX modal details
        return response()->json($product);
    }
}
