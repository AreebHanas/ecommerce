<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder {
    public function run() {
        \App\Models\Category::truncate();
        $cats = [
            ['name'=>'Electronics','slug'=>'electronics'],
            ['name'=>'Clothing','slug'=>'clothing'],
            ['name'=>'Home','slug'=>'home'],
        ];
        foreach ($cats as $c) Category::create($c);
    }
}
