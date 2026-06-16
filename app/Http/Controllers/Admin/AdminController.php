<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Shift;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        
        $totalSalesToday = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');
            
        $totalOrdersToday = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        // Sales by Payment Method
        $paymentMethods = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->select('payment_method', DB::raw('sum(total_amount) as total'))
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();

        $cashSalesToday = $paymentMethods['cash'] ?? 0;
        $qrisSalesToday = $paymentMethods['qris'] ?? 0;
        $cardSalesToday = $paymentMethods['card'] ?? 0;

        // Stock alerts (low stock)
        $lowStockProducts = Product::where('stock', '<=', 15)->get();

        // Chart data: Daily sales for last 7 days
        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $sales = Order::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->sum('total_amount');
            $chartLabels[] = $date->format('d M');
            $chartData[] = (float) $sales;
        }

        // Recent orders
        $recentOrders = Order::with(['table', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Active Shifts
        $activeShifts = Shift::with('user')
            ->whereNull('end_time')
            ->get();

        // Top selling products today
        $topProducts = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereDate('orders.created_at', $today)
            ->where('orders.status', 'completed')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as qty_sold'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('qty_sold', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSalesToday',
            'totalOrdersToday',
            'cashSalesToday',
            'qrisSalesToday',
            'cardSalesToday',
            'lowStockProducts',
            'chartLabels',
            'chartData',
            'recentOrders',
            'activeShifts',
            'topProducts'
        ));
    }
}
