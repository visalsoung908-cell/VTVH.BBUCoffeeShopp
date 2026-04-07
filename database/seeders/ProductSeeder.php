<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Hot Coffee Category
            [
                'name' => 'Espresso',
                'description' => 'Strong and rich coffee shot, perfect for energy boost. Made from 100% Arabica beans.',
                'category' => 'Hot Coffee',
                'price' => 3.50,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Americano',
                'description' => 'Espresso diluted with hot water, smooth and bold flavor.',
                'category' => 'Hot Coffee',
                'price' => 3.00,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso with steamed milk and thick foam, Italian classic.',
                'category' => 'Hot Coffee',
                'price' => 4.50,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Latte',
                'description' => 'Smooth espresso with steamed milk and light foam, creamy and delicious.',
                'category' => 'Hot Coffee',
                'price' => 4.50,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            
            // Mocha Category
            [
                'name' => 'Classic Mocha',
                'description' => 'Espresso with chocolate syrup and steamed milk, topped with whipped cream.',
                'category' => 'Mocha',
                'price' => 5.00,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'White Mocha',
                'description' => 'Espresso with white chocolate and steamed milk, sweet and creamy.',
                'category' => 'Mocha',
                'price' => 5.50,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Dark Mocha',
                'description' => 'Rich dark chocolate espresso blend, intense chocolate flavor.',
                'category' => 'Mocha',
                'price' => 5.50,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Caramel Mocha',
                'description' => 'Mocha with caramel syrup and whipped cream, sweet and indulgent.',
                'category' => 'Mocha',
                'price' => 5.75,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Hazelnut Mocha',
                'description' => 'Mocha with hazelnut syrup, nutty and chocolatey perfection.',
                'category' => 'Mocha',
                'price' => 5.75,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            
            // Cafe Category
            [
                'name' => 'Iced Cafe Latte',
                'description' => 'Chilled espresso with cold milk over ice, refreshing and smooth.',
                'category' => 'Cafe',
                'price' => 4.75,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'French Vanilla',
                'description' => 'Smooth coffee with vanilla flavor, classic and aromatic.',
                'category' => 'Cafe',
                'price' => 4.25,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Hazelnut Cafe',
                'description' => 'Rich coffee with hazelnut syrup, nutty aroma.',
                'category' => 'Cafe',
                'price' => 4.25,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Irish Cream',
                'description' => 'Coffee with Irish cream flavor (non-alcoholic), smooth and creamy.',
                'category' => 'Cafe',
                'price' => 4.50,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ],
            [
                'name' => 'Caramel Macchiato',
                'description' => 'Vanilla syrup with espresso, steamed milk, and caramel drizzle.',
                'category' => 'Cafe',
                'price' => 5.25,
                'is_available' => true,
                'sugar_options' => ['0%', '25%', '50%', '75%', '100%'],
                'ice_options' => ['with_ice', 'no_ice']
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}