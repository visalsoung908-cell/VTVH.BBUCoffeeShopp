<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'កន្ត្រករបស់អ្នកនៅទទេ');
        }
        
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('user.checkout.index', compact('cartItems', 'total'));
    }
    
    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'notes' => 'nullable|string'
        ]);
        
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'កន្ត្រករបស់អ្នកនៅទទេ');
        }
        
        DB::beginTransaction();
        
        try {
            // បង្កើត Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $cartItems->sum(function($item) {
                    return $item->product->price * $item->quantity;
                }),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'notes' => $request->notes
            ]);
            
            // បង្កើត Order Items
            foreach ($cartItems as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product->price,
                    'sugar_level' => $cart->sugar_level
                ]);
            }
            
            // លុប Cart
            Cart::where('user_id', Auth::id())->delete();
            
            DB::commit();
            
            return redirect()->route('order.success')->with('success', 'ការបញ្ជាទិញរបស់អ្នកបានជោគជ័យ!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            // កត់ត្រាកំហុស
            Log::error('Checkout Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()->with('error', 'មានបញ្ហាក្នុងការបញ្ជាទិញ: ' . $e->getMessage());
        }
    }
    
    public function success()
    {
        return view('user.checkout.success');
    }
}