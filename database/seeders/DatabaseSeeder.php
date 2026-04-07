<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder  extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Espresso',
                'description' => 'Strong and rich coffee shot, perfect for a quick energy boost. Made from 100% Arabica beans, finely ground and brewed to perfection.',
                'price' => 3.50,
                'image' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso with steamed milk foam, topped with cocoa powder. A perfect balance of rich espresso and creamy milk.',
                'price' => 4.50,
                'image' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Latte',
                'description' => 'Smooth espresso with steamed milk and a light layer of foam. A classic favorite for those who enjoy a creamy coffee experience.',
                'price' => 4.00,
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Americano',
                'description' => 'Espresso diluted with hot water for a smooth, rich flavor. Perfect for those who enjoy a lighter coffee taste.',
                'price' => 3.00,
                'image' => 'https://images.unsplash.com/photo-1559496415-c9f5b5b2e4d9?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Mocha',
                'description' => 'Espresso with chocolate syrup and steamed milk, topped with whipped cream. A delicious blend of coffee and chocolate.',
                'price' => 5.00,
                'image' => 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Caramel Macchiato',
                'description' => 'Vanilla-flavored milk with espresso and caramel drizzle. A sweet and creamy treat for caramel lovers.',
                'price' => 5.50,
                'image' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Cold Brew',
                'description' => 'Smooth, cold-brewed coffee steeped for 12 hours. Less acidic and incredibly smooth.',
                'price' => 4.50,
                'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=300',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Irish Coffee',
                'description' => 'Coffee with Irish whiskey, sugar, and topped with cream. A classic warm cocktail.',
                'price' => 6.50,
                'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=300',
                'stock' => 100,
                'is_active' => true
            ]
        ];
        
        foreach($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}