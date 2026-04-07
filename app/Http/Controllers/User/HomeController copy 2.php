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
        $query = Product::where('is_active', true);
        
        // Search by type
        $searchBy = $request->get('search_by', 'name');
        $searchTerm = $request->get('q');
        
        if ($searchTerm) {
            if ($searchBy == 'name') {
                $query->where('name', 'LIKE', "%{$searchTerm}%");
            } elseif ($searchBy == 'description') {
                $query->where('description', 'LIKE', "%{$searchTerm}%");
            } elseif ($searchBy == 'price') {
                $query->where('price', 'LIKE', "%{$searchTerm}%");
            } elseif ($searchBy == 'sugar') {
                $query->where('sugar_levels', 'LIKE', "%{$searchTerm}%");
            }
        }
        
        // Filter by price range
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        
        if ($minPrice) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice) {
            $query->where('price', '<=', $maxPrice);
        }
        
        // Filter by sugar level
        $sugarLevel = $request->get('sugar_level');
        if ($sugarLevel) {
            $query->where('sugar_levels', 'LIKE', "%{$sugarLevel}%");
        }
        
        $products = $query->orderBy('created_at', 'desc')->paginate(12);
        
        // Keep search parameters for pagination
        $products->appends($request->all());
        
        return view('user.products.index', compact('products'));
    }
}