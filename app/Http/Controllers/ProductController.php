<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Home page
    public function home()
    {
        $categories = Category::all();
        $featuredProducts = Product::orderBy('created_at', 'desc')->take(6)->get();
        return view('home', compact('categories', 'featuredProducts'));
    }

    // Shop page
    public function shop(Request $request)
    {
        $categories = Category::all();

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $products = $category->products()->paginate(12);
        } else {
            $products = Product::paginate(12);
            $category = null;
        }

        return view('shop', compact('categories', 'products', 'category'));
    }

    // Show a single product by slug + related products
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        // fetch related products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
