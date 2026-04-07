<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Constructor - Apply middleware
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display cart contents
     */
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });
        
        $tax = $subtotal * 0.1; // 10% tax
        $grandTotal = $subtotal + $tax;
        
        return view('user.cart.index', compact('cartItems', 'subtotal', 'tax', 'grandTotal'));
    }
    
    /**
     * Add product to cart with sugar and ice options
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'sugar_level' => 'required|in:0%,25%,50%,75%,100%',
            'ice_option' => 'required|in:with_ice,no_ice',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check if item already exists in cart with same options
        $existingCart = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('sugar_level', $request->sugar_level)
            ->where('ice_option', $request->ice_option)
            ->first();

        if ($existingCart) {
            $existingCart->quantity += $request->quantity;
            $existingCart->save();
            $message = 'បានបន្ថែមទៅកន្ត្រកដោយជោគជ័យ!';
            $success = true;
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'sugar_level' => $request->sugar_level,
                'ice_option' => $request->ice_option,
                'price' => $product->price
            ]);
            $message = 'បានបន្ថែមទៅកន្ត្រកដោយជោគជ័យ!';
            $success = true;
        }
        
        // Get updated cart count
        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

        if ($request->ajax()) {
            return response()->json([
                'success' => $success, 
                'message' => $message,
                'cart_count' => $cartCount
            ]);
        }
        
        return redirect()->back()->with('success', $message);
    }
    
    /**
     * Update cart item quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $cartItem = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->back()->with('success', 'បានធ្វើបច្ចុប្បន្នភាពកន្ត្រកដោយជោគជ័យ!');
    }
    
    /**
     * Remove item from cart
     */
    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        
        $cartItem->delete();

        return redirect()->back()->with('success', 'បានលុបផលិតផលចេញពីកន្ត្រក!');
    }
    
    /**
     * Clear entire cart
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->back()->with('success', 'បានលុបកន្ត្រកទាំងមូល!');
    }
}