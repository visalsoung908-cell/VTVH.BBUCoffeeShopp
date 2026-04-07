<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                      ->with('items.product')
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);
        
        return view('admin.users.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        // ពិនិត្យថាការបញ្ជាទិញនេះជារបស់អ្នកប្រើប្រាស់បច្ចុប្បន្ន
        if ($order->user_id !== auth()->id()) {
            abort(403, 'អ្នកគ្មានសិទ្ធិមើលការបញ្ជាទិញនេះទេ');
        }
        
        $order->load('items.product');
        return view('user.orders.show', compact('order'));
    }
}