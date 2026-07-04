<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_categories' => Category::count(),
            'pending_orders' => Order::where('status', 'menunggu')->count(),
            'new_users_today' => User::whereDate('created_at', Carbon::today())->count(),
            'orders_today' => Order::whereDate('created_at', Carbon::today())->count(),
            'total_revenue' => Order::where('status', 'selesai')->sum('total'),
            'revenue_today' => Order::where('status', 'selesai')->whereDate('created_at', Carbon::today())->sum('total'),
            'pending_withdrawals' => \App\Models\Withdrawal::where('status', 'pending')->count(),
            'pending_role_requests' => \App\Models\RoleUpgradeRequest::pending()->count(),
        ];

        // Recent orders
        $recentOrders = Order::with(['user', 'orderItems'])
            ->latest()
            ->take(5)
            ->get();

        // Recent users
        $recentUsers = User::latest()
            ->take(5)
            ->get();

        // Orders by status chart data
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Orders last 7 days
        $ordersByDay = Order::where('created_at', '>=', Carbon::now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'recentUsers',
            'ordersByStatus',
            'ordersByDay'
        ));
    }
}
