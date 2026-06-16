<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->get('range', 'today');
        $cashierId = $request->get('cashier_id');
        $paymentMethod = $request->get('payment_method');
        $startDateStr = $request->get('start_date');
        $endDateStr = $request->get('end_date');

        // Determine date filter
        $startDate = Carbon::today();
        $endDate = Carbon::today()->endOfDay();

        if ($range === 'yesterday') {
            $startDate = Carbon::yesterday();
            $endDate = Carbon::yesterday()->endOfDay();
        } elseif ($range === 'last_7_days') {
            $startDate = Carbon::today()->subDays(6);
            $endDate = Carbon::today()->endOfDay();
        } elseif ($range === 'this_month') {
            $startDate = Carbon::today()->startOfMonth();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($range === 'custom' && $startDateStr && $endDateStr) {
            $startDate = Carbon::parse($startDateStr)->startOfDay();
            $endDate = Carbon::parse($endDateStr)->endOfDay();
        }

        // Build query for Orders
        $orderQuery = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($cashierId) {
            $orderQuery->where('user_id', $cashierId);
        }

        if ($paymentMethod) {
            $orderQuery->where('payment_method', $paymentMethod);
        }

        // Aggregate main KPIs
        $totalOrders = $orderQuery->count();
        $totalRevenue = $orderQuery->sum('total_amount');
        
        $cashSales = (clone $orderQuery)->where('payment_method', 'cash')->sum('total_amount');
        $qrisSales = (clone $orderQuery)->where('payment_method', 'qris')->sum('total_amount');
        $cardSales = (clone $orderQuery)->where('payment_method', 'card')->sum('total_amount');

        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Top Selling Products
        $itemQuery = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate, $endDate]);

        if ($cashierId) {
            $itemQuery->where('orders.user_id', $cashierId);
        }
        if ($paymentMethod) {
            $itemQuery->where('orders.payment_method', $paymentMethod);
        }

        $topProducts = (clone $itemQuery)
            ->select(
                'products.name',
                'products.sku',
                DB::raw('SUM(order_items.quantity) as qty_sold'),
                DB::raw('SUM(order_items.subtotal) as total_sales')
            )
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderBy('qty_sold', 'desc')
            ->limit(10)
            ->get();

        // Sales by Category
        $categoryBreakdown = (clone $itemQuery)
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'categories.name',
                DB::raw('SUM(order_items.subtotal) as sales_amount')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('sales_amount', 'desc')
            ->get();

        // Get Cashier users list for filter dropdown
        $cashiers = User::whereHas('roles', function($q) {
            $q->where('name', 'cashier');
        })->get();

        // Daily trend data inside the selected date range
        $daysDiff = $startDate->diffInDays($endDate);
        $chartLabels = [];
        $chartData = [];

        for ($i = 0; $i <= min($daysDiff, 31); $i++) {
            $currentDate = (clone $startDate)->addDays($i);
            $daySales = (clone $orderQuery)
                ->whereDate('created_at', $currentDate)
                ->sum('total_amount');
            
            $chartLabels[] = $currentDate->format('d M');
            $chartData[] = (float)$daySales;
        }

        return view('admin.reports.index', compact(
            'range',
            'cashierId',
            'paymentMethod',
            'startDateStr',
            'endDateStr',
            'totalRevenue',
            'totalOrders',
            'cashSales',
            'qrisSales',
            'cardSales',
            'averageOrderValue',
            'topProducts',
            'categoryBreakdown',
            'cashiers',
            'chartLabels',
            'chartData'
        ));
    }
}
