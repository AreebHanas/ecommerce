<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function __construct() { $this->middleware('auth');}

    public function index() {
        $orders = auth()->user()->orders()->orderBy('created_at','desc')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order) {
        $this->authorize('view', $order); // optional policy or manual check
        return view('orders.show', compact('order'));
    }
}
