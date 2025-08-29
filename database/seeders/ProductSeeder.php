<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder {
    public function run() {
        \App\Models\Product::truncate();
        $electronics = Category::where('slug','electronics')->first();
        $clothing = Category::where('slug','clothing')->first();

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'Sample Phone',
            'slug' => 'sample-phone',
            'description' => 'A sample smartphone.',
            'price' => 19999.00,
            'stock' => 10,
            'image' => null
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'name' => 'T-Shirt',
            'slug' => 't-shirt-basic',
            'description' => 'Basic cotton T-Shirt.',
            'price' => 899.00,
            'stock' => 50,
            'image' => null
        ]);
    }
}
