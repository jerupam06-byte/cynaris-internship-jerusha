<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Electronics', 'Workspace', 'Books', 'Accessories', 'Audio'];
        $categoryName = fake()->randomElement($categories);

        $category = Category::firstOrCreate(
            ['slug' => Str::slug($categoryName)],
            [
                'name' => $categoryName,
                'description' => "{$categoryName} products managed in the Cynaris MVC catalog.",
            ]
        );

        return [
            'category_id' => $category->id,
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(14),
            'price' => fake()->randomFloat(2, 199, 14999),
            'category' => $category->name,
        ];
    }
}
