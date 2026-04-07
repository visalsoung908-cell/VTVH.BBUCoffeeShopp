<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of products with filters
     */
    public function index(Request $request)
    {
        $query = Product::where('is_available', true);
        
        // Search by name
        if ($request->has('q') && $request->q) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        // Filter by price range
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Sort products
        $sort = $request->get('sort', 'name_asc');
        switch ($sort) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }
        
        // Get products with pagination
        $products = $query->paginate(12);
        
        // Get category counts for sidebar
        $categoryCounts = [
            'Hot Coffee' => Product::where('category', 'Hot Coffee')->where('is_available', true)->count(),
            'Mocha' => Product::where('category', 'Mocha')->where('is_available', true)->count(),
            'Cafe' => Product::where('category', 'Cafe')->where('is_available', true)->count(),
        ];
        
        $allProductsCount = Product::where('is_available', true)->count();
        
        // Get cart count for authenticated user
        $cartCount = Auth::check() ? Cart::where('user_id', Auth::id())->sum('quantity') : 0;
        
        return view('user.products.index', compact('products', 'categoryCounts', 'allProductsCount', 'cartCount'));
    }
    
    /**
     * Display products by category
     */
    public function byCategory($category, Request $request)
    {
        // Validate category
        $validCategories = ['Hot Coffee', 'Mocha', 'Cafe'];
        if (!in_array($category, $validCategories)) {
            abort(404);
        }
        
        $query = Product::where('category', $category)->where('is_available', true);
        
        // Search within category
        if ($request->has('q') && $request->q) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        
        // Filter by price range
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        $products = $query->paginate(12);
        
        $categoryCounts = [
            'Hot Coffee' => Product::where('category', 'Hot Coffee')->where('is_available', true)->count(),
            'Mocha' => Product::where('category', 'Mocha')->where('is_available', true)->count(),
            'Cafe' => Product::where('category', 'Cafe')->where('is_available', true)->count(),
        ];
        
        $allProductsCount = Product::where('is_available', true)->count();
        
        return view('user.products.index', compact('products', 'categoryCounts', 'allProductsCount', 'category'));
    }
    
    /**
     * Filter products by category (AJAX)
     */
    public function filterByCategory($category)
    {
        $products = Product::where('category', $category)
            ->where('is_available', true)
            ->get(['id', 'name', 'description', 'price', 'image', 'category']);
        
        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }
    
    /**
     * Display product details
     */
    public function show($id)
    {
        $product = Product::where('is_available', true)->findOrFail($id);
        
        // Get related products from same category
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $id)
            ->where('is_available', true)
            ->limit(4)
            ->get();
        
        // Sugar options array
        $sugarOptions = [
            '0%' => 'គ្មានស្ករ',
            '25%' => 'ផ្អែមតិចតួច',
            '50%' => 'ផ្អែមល្មម',
            '75%' => 'ផ្អែម',
            '100%' => 'ផ្អែមខ្លាំង'
        ];
        
        // Ice options array
        $iceOptions = [
            'with_ice' => 'ជាមួយទឹកកក',
            'no_ice' => 'គ្មានទឹកកក'
        ];
        
        return view('user.products.show', compact('product', 'relatedProducts', 'sugarOptions', 'iceOptions'));
    }
    
    /**
     * Get product detail as JSON (for modal)
     */
    public function getProductDetail($id)
    {
        $product = Product::where('is_available', true)
            ->select('id', 'name', 'description', 'price', 'image', 'category')
            ->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'product' => $product,
            'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
            'ice_options' => ['with_ice', 'no_ice']
        ]);
    }
    
    /**
     * Search products with advanced filtering
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        
        $productsQuery = Product::where('is_available', true);
        
        if (!empty($query)) {
            $productsQuery->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            });
        }
        
        if (!empty($category)) {
            $productsQuery->where('category', $category);
        }
        
        if (!empty($minPrice)) {
            $productsQuery->where('price', '>=', $minPrice);
        }
        
        if (!empty($maxPrice)) {
            $productsQuery->where('price', '<=', $maxPrice);
        }
        
        $products = $productsQuery->orderBy('name', 'asc')->paginate(12);
        
        // Preserve query parameters in pagination links
        $products->appends([
            'q' => $query,
            'category' => $category,
            'min_price' => $minPrice,
            'max_price' => $maxPrice
        ]);
        
        $categoryCounts = [
            'Hot Coffee' => Product::where('category', 'Hot Coffee')->where('is_available', true)->count(),
            'Mocha' => Product::where('category', 'Mocha')->where('is_available', true)->count(),
            'Cafe' => Product::where('category', 'Cafe')->where('is_available', true)->count(),
        ];
        
        $allProductsCount = Product::where('is_available', true)->count();
        
        return view('user.products.index', compact('products', 'categoryCounts', 'allProductsCount'));
    }
    
    /**
     * API search for live search (returns JSON)
     */
    public function apiSearch(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query) || strlen($query) < 1) {
            return response()->json([]);
        }
        
        $products = Product::where('is_available', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            })
            ->limit(10)
            ->get(['id', 'name', 'price', 'image', 'category']);
        
        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }
    
    /**
     * Get featured products for homepage
     */
    public function getFeaturedProducts($limit = 8)
    {
        $products = Product::where('is_available', true)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
        
        return response()->json($products);
    }
    
    /**
     * Get products by price range
     */
    public function getByPriceRange(Request $request)
    {
        $min = $request->get('min', 0);
        $max = $request->get('max', 100);
        
        $products = Product::where('is_available', true)
            ->whereBetween('price', [$min, $max])
            ->orderBy('price', 'asc')
            ->get();
        
        return response()->json($products);
    }
    
    /**
     * Get popular products
     */
    public function getPopularProducts($limit = 4)
    {
        // You can modify this query based on order items count
        $products = Product::where('is_available', true)
            ->orderBy('id', 'desc') // Replace with popularity logic
            ->limit($limit)
            ->get();
        
        return response()->json($products);
    }
}