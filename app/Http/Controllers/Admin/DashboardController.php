<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $revenue = Order::where('status', 'completed')->sum('total_amount');
        $recentOrders = Order::with('user')->latest()->take(10)->get();
        
        // ទិន្នន័យសម្រាប់ក្រាហ្វ (7 ថ្ងៃចុងក្រោយ)
        $salesData = $this->getSalesData();
        $weeklySales = $this->getWeeklySales();
        $topProducts = $this->getTopProducts();
        
        return view('admin.dashboard', compact(
            'totalProducts', 'totalOrders', 'totalUsers', 
            'revenue', 'recentOrders', 'salesData', 'weeklySales', 'topProducts'
        ));
    }
    
    private function getSalesData()
    {
        // ទិន្នន័យប្រចាំថ្ងៃ 7 ថ្ងៃចុងក្រោយ
        $sales = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_sales')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        
        $dates = [];
        $orders = [];
        $salesAmount = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dates[] = now()->subDays($i)->format('d/m');
            
            $sale = $sales->firstWhere('date', $date);
            $orders[] = $sale ? $sale->total_orders : 0;
            $salesAmount[] = $sale ? $sale->total_sales : 0;
        }
        
        return [
            'dates' => $dates,
            'orders' => $orders,
            'sales' => $salesAmount
        ];
    }
    
    private function getWeeklySales()
    {
        // ទិន្នន័យប្រចាំសប្តាហ៍ (7 ថ្ងៃ)
        $weekly = Order::select(
                DB::raw('DAYOFWEEK(created_at) as day'),
                DB::raw('COUNT(*) as total_orders')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('day')
            ->get();
        
        $days = ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍', 'អាទិត្យ'];
        $orders = [];
        
        for ($i = 1; $i <= 7; $i++) {
            $dayData = $weekly->firstWhere('day', $i);
            $orders[] = $dayData ? $dayData->total_orders : 0;
        }
        
        return [
            'days' => $days,
            'orders' => $orders
        ];
    }
    
    private function getTopProducts()
    {
        // ផលិតផលដែលលក់ដាច់ជាងគេ
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        return $topProducts;
    }
}