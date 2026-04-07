<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Slide;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display home page with slideshow and featured products
     */
    public function index()
    {
        // ទាញយក slides សម្រាប់បង្ហាញ
        $slides = Slide::where('is_active', true)
                      ->orderBy('order', 'asc')
                      ->get();
        
        // ទាញយកផលិតផលពិសេស (featured products)
        $products = Product::where('is_active', true)
                          ->orderBy('created_at', 'desc')
                          ->take(8)
                          ->get();
        
        // ទាញយកចំនួនផលិតផលតាមប្រភេទ (បន្ថែមនេះ!)
        $categoryCounts = [
            'Hot Coffee' => Product::where('category', 'Hot Coffee')->where('is_active', true)->count(),
            'Mocha' => Product::where('category', 'Mocha')->where('is_active', true)->count(),
            'Cafe' => Product::where('category', 'Cafe')->where('is_active', true)->count(),
        ];
        
        // បញ្ជូន $categoryCounts ទៅកាន់ View
        return view('user.home', compact('slides', 'products', 'categoryCounts'));
    }
    
    /**
     * Display all products with filtering
     */
    public function products(Request $request)
    {
        $query = Product::where('is_active', true);
        
        // ស្វែងរកតាមឈ្មោះ
        if ($request->has('q') && $request->q) {
            $searchTerm = $request->q;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('name', 'LIKE', '%' . strtoupper($searchTerm) . '%')
                  ->orWhere('name', 'LIKE', '%' . strtolower($searchTerm) . '%');
            });
        }
        
        // តម្រងតាមប្រភេទ
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        // តម្រងតាមតម្លៃ
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        $products = $query->orderBy('created_at', 'desc')
                         ->paginate(12);
        
        // បន្ថែម query parameters ទៅ pagination
        $products->appends(request()->query());
        
        // ទាញយកចំនួនផលិតផលតាមប្រភេទសម្រាប់ sidebar
        $categoryCounts = [
            'Hot Coffee' => Product::where('category', 'Hot Coffee')->where('is_active', true)->count(),
            'Mocha' => Product::where('category', 'Mocha')->where('is_active', true)->count(),
            'Cafe' => Product::where('category', 'Cafe')->where('is_active', true)->count(),
        ];
        
        $allProductsCount = Product::where('is_active', true)->count();
        
        return view('user.products.index', compact('products', 'categoryCounts', 'allProductsCount'));
    }
    
    /**
     * Display single product detail
     */
    public function show($id)
    {
        $product = Product::where('is_active', true)->findOrFail($id);
        
        // ទាញយកផលិតផលដែលពាក់ព័ន្ធ (same category)
        $relatedProducts = Product::where('category', $product->category)
                                  ->where('id', '!=', $id)
                                  ->where('is_active', true)
                                  ->limit(4)
                                  ->get();
        
        return view('user.products.detail', compact('product', 'relatedProducts'));
    }
    
    /**
     * Search products (returns view)
     */
    public function search(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (empty($searchTerm)) {
            return redirect()->route('products.index');
        }
        
        $products = Product::where('is_active', true)
                          ->where(function($query) use ($searchTerm) {
                              $query->where('name', 'LIKE', '%' . $searchTerm . '%')
                                    ->orWhere('name', 'LIKE', '%' . strtoupper($searchTerm) . '%')
                                    ->orWhere('name', 'LIKE', '%' . strtolower($searchTerm) . '%')
                                    ->orWhere('description', 'LIKE', '%' . $searchTerm . '%');
                          })
                          ->orderBy('created_at', 'desc')
                          ->paginate(12);
        
        $products->appends(['q' => $searchTerm]);
        
        $categoryCounts = [
            'Hot Coffee' => Product::where('category', 'Hot Coffee')->where('is_active', true)->count(),
            'Mocha' => Product::where('category', 'Mocha')->where('is_active', true)->count(),
            'Cafe' => Product::where('category', 'Cafe')->where('is_active', true)->count(),
        ];
        
        $allProductsCount = Product::where('is_active', true)->count();
        
        return view('user.products.index', compact('products', 'categoryCounts', 'allProductsCount'));
    }
    
    /**
     * API for live search (returns JSON)
     */
    public function apiSearch(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (empty($searchTerm) || strlen($searchTerm) < 2) {
            return response()->json([]);
        }
        
        $products = Product::where('is_active', true)
                          ->where(function($q) use ($searchTerm) {
                              $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                                ->orWhere('name', 'LIKE', '%' . strtoupper($searchTerm) . '%')
                                ->orWhere('name', 'LIKE', '%' . strtolower($searchTerm) . '%');
                          })
                          ->limit(10)
                          ->get(['id', 'name', 'price', 'image']);
        
        return response()->json($products);
    }
    
    /**
     * Filter products by category (AJAX)
     */
    public function filterByCategory($category)
    {
        $products = Product::where('category', $category)
                          ->where('is_active', true)
                          ->get(['id', 'name', 'price', 'image', 'category']);
        
        return response()->json([
            'success' => true,
            'products' => $products,
            'count' => $products->count()
        ]);
    }
}