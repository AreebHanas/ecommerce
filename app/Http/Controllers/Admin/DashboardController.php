<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        // ✅ Counts
        $ordersCount   = Order::count();
        $productsCount = Product::count();
        $usersCount    = User::count();

        // ✅ Recent Orders
        $recentOrders = Order::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // ✅ Monthly Sales
        $monthlySales = Order::selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month'); // [month => total]

        // Prepare months & salesData arrays for Chart.js
        $months = [];
        $salesData = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('F', mktime(0, 0, 0, $i, 1));
            $salesData[] = $monthlySales->get($i) ?? 0;
        }

        // ✅ Orders by Category
        $ordersByCategory = Category::leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->select('categories.name')
            ->selectRaw('COUNT(DISTINCT order_items.order_id) as orders_count')
            ->groupBy('categories.id', 'categories.name')
            ->pluck('orders_count', 'categories.name'); // [category_name => count]

        $categories = $ordersByCategory->keys(); // ['Electronics', 'Clothing', ...]
        $categoryData = $ordersByCategory->values(); // [5, 3, 7, ...]

        return view('admin.dashboard', compact(
            'ordersCount',
            'productsCount',
            'usersCount',
            'recentOrders',
            'months',
            'salesData',
            'categories',
            'categoryData'
        ));
    }
}
