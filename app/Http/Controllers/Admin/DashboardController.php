<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct() { $this->middleware(['auth']); }

    public function index() {
        $ordersCount = Order::count();
        $productsCount = Product::count();
        $usersCount = User::count();
        $recentOrders = Order::orderBy('created_at','desc')->take(10)->get();

        return view('admin.dashboard', compact('ordersCount','productsCount','usersCount','recentOrders'));
    }
}
