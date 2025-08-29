<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    public function show()
    {
        $user = auth()->user();
        $cart = $user ? $user->cart : null;
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error','Cart is empty');
        }
        $items = $cart->items()->with('product')->get()->map(function($item){
            return [
                'product' => $item->product,
                'quantity' => $item->quantity,
                'subtotal' => $item->product->price * $item->quantity
            ];
        });
        $total = $items->sum('subtotal');
        return view('checkout.show', compact('items','total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'city' => 'required|string',
            'postal' => 'nullable|string',
        ]);
        $user = auth()->user();
        $cart = $user ? $user->cart : null;
        if (!$cart || $cart->items->isEmpty()) return back()->with('error','Cart empty');

        DB::transaction(function() use ($request, $cart, $user) {
            $total = 0;
            foreach ($cart->items as $item) {
                $total += $item->product->price * $item->quantity;
            }
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total' => $total,
                'shipping_address' => json_encode([
                    'address' => $request->address,
                    'city' => $request->city,
                    'postal' => $request->postal
                ]),
            ]);
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);
                // Optionally reduce stock: $item->product->decrement('stock', $item->quantity);
            }
            $cart->items()->delete();
        });
        return redirect()->route('orders.index')->with('success','Order placed.');
    }
}
