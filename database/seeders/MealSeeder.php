<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meal;
use App\Models\Category;

class MealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $meals = [
            // Pizza
            [
                'name' => 'Margherita Pizza',
                'description' => 'Classic pizza with tomato sauce, mozzarella cheese, and fresh basil',
                'price' => 12.99,
                'category_id' => Category::where('name', 'Pizza')->first()->id,
            ],
            [
                'name' => 'Pepperoni Pizza',
                'description' => 'Delicious pizza topped with pepperoni slices and mozzarella cheese',
                'price' => 14.99,
                'category_id' => Category::where('name', 'Pizza')->first()->id,
            ],
            // Burgers
            [
                'name' => 'Classic Burger',
                'description' => 'Juicy beef patty with lettuce, tomato, onions, and special sauce',
                'price' => 10.99,
                'category_id' => Category::where('name', 'Burgers')->first()->id,
            ],
            [
                'name' => 'Cheese Burger',
                'description' => 'Beef patty with cheddar cheese, lettuce, tomato, and pickles',
                'price' => 11.99,
                'category_id' => Category::where('name', 'Burgers')->first()->id,
            ],
            // Pasta
            [
                'name' => 'Spaghetti Carbonara',
                'description' => 'Creamy pasta with pancetta, eggs, and parmesan cheese',
                'price' => 13.99,
                'category_id' => Category::where('name', 'Pasta')->first()->id,
            ],
            [
                'name' => 'Penne Arrabbiata',
                'description' => 'Spicy tomato sauce pasta with garlic and red chili peppers',
                'price' => 12.99,
                'category_id' => Category::where('name', 'Pasta')->first()->id,
            ],
            // Salads
            [
                'name' => 'Caesar Salad',
                'description' => 'Fresh romaine lettuce with caesar dressing, croutons, and parmesan',
                'price' => 8.99,
                'category_id' => Category::where('name', 'Salads')->first()->id,
            ],
            [
                'name' => 'Greek Salad',
                'description' => 'Mixed greens with feta cheese, olives, tomatoes, and cucumbers',
                'price' => 9.99,
                'category_id' => Category::where('name', 'Salads')->first()->id,
            ],
            // Desserts
            [
                'name' => 'Chocolate Cake',
                'description' => 'Rich chocolate layer cake with chocolate frosting',
                'price' => 6.99,
                'category_id' => Category::where('name', 'Desserts')->first()->id,
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Classic Italian dessert with coffee-soaked ladyfingers and mascarpone',
                'price' => 7.99,
                'category_id' => Category::where('name', 'Desserts')->first()->id,
            ],
            // Drinks
            [
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice',
                'price' => 4.99,
                'category_id' => Category::where('name', 'Drinks')->first()->id,
            ],
            [
                'name' => 'Iced Coffee',
                'description' => 'Cold brewed coffee served over ice',
                'price' => 3.99,
                'category_id' => Category::where('name', 'Drinks')->first()->id,
            ],
        ];

        foreach ($meals as $meal) {
            Meal::create($meal);
        }
    }
}
