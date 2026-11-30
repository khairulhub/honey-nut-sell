<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = (object) [
            'total_orders'      => Order::count(),
            'pending_orders'    => Order::where('payment_status', 'pending')->count(),
            'verified_orders'   => Order::where('payment_status', 'verified')->count(),
            'total_revenue'     => Order::where('payment_status', 'verified')->sum('total'),
            'total_products'    => Product::count(),
            'active_products'   => Product::active()->count(),
            'total_categories'  => Category::count(),
        ];

        $recentOrders = Order::latest()->take(8)->get();
        $pendingPayments = Order::pendingPayment()->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingPayments'));
    }
}
