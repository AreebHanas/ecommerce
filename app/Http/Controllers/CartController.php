<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $cart = $user ? $user->cart : null;
        $items = $cart ? $cart->items()->with('product')->get() : collect();
        $items = $items->map(function($item) {
            return [
                'product' => $item->product,
                'quantity' => $item->quantity,
                'subtotal' => $item->product->price * $item->quantity
            ];
        });
        $total = $items->sum('subtotal');
        return view('cart.index', compact('items','total'));
    }

    public function add(Request $request)
    {
        $request->validate(['product_id'=>'required|int', 'quantity'=>'nullable|int|min:1']);
        $product = Product::findOrFail($request->product_id);
        $user = auth()->user();
        if (!$user) return back()->with('error','Login required');

        $cart = $user->cart ?: $user->cart()->create();
        $item = $cart->items()->where('product_id', $product->id)->first();
        $qty = $request->quantity ?? 1;
        if ($item) {
            $item->quantity += $qty;
            $item->save();
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $qty
            ]);
        }
        return back()->with('success','Product added to cart.');
    }

    public function remove(Request $request)
    {
        $user = auth()->user();
        if (!$user) return back()->with('error','Login required');
        $cart = $user->cart;
        if ($cart) {
            $cart->items()->where('product_id', $request->product_id)->delete();
        }
        return back()->with('success','Product removed.');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        if (!$user) return back()->with('error','Login required');
        $cart = $user->cart;
        $updates = $request->input('quantities', []);
        if ($cart) {
            foreach ($updates as $pid => $qty) {
                $item = $cart->items()->where('product_id', $pid)->first();
                if ($item) {
                    $item->quantity = max(1, (int)$qty);
                    $item->save();
                }
            }
        }
        return back()->with('success','Cart updated.');
    }
}
