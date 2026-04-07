<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
                          ->orderBy('created_at', 'desc')
                          ->take(8)
                          ->get();
        
        return view('user.home', compact('products'));
    }
    
    public function products()
    {
        $products = Product::where('is_active', true)
                          ->orderBy('created_at', 'desc')
                          ->paginate(12);
        
        return view('user.products.index', compact('products'));
    }
    
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('user.products.detail', compact('product'));
    }
    
    public function search(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (empty($searchTerm)) {
            $products = Product::where('is_active', true)
                              ->orderBy('created_at', 'desc')
                              ->paginate(12);
            return view('user.products.index', compact('products'));
        }
        
        $products = Product::where('is_active', true)
                          ->where('name', 'LIKE', '%' . $searchTerm . '%')
                          ->orderBy('created_at', 'desc')
                          ->paginate(12);
        
        $products->appends(['q' => $searchTerm]);
        
        return view('user.products.index', compact('products'));
    }
    
    // API for live search (returns JSON)
    public function apiSearch(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (empty($searchTerm)) {
            return response()->json([]);
        }
        
        $products = Product::where('is_active', true)
                          ->where('name', 'LIKE', '%' . $searchTerm . '%')
                          ->orWhere('name', 'LIKE', '%' . strtoupper($searchTerm) . '%')
                          ->orWhere('name', 'LIKE', '%' . strtolower($searchTerm) . '%')
                          ->limit(10)
                          ->get(['id', 'name', 'price']);
        
        return response()->json($products);
    }
}