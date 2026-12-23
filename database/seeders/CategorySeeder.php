<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $categoryNames = [
                'men' => ['T-Shirts', 'Shirts', 'Hoodies', 'Pants', 'Sportswear', 'Jackets', 'Jeans', 'Shorts', 'Sweaters', 'Accessories'],
                'women' => ['T-Shirts', 'Shirts', 'Hoodies', 'Pants', 'Sportswear', 'Dresses', 'Skirts', 'Jackets', 'Jeans', 'Accessories'],
            ];
            $categoryImages = [
                'men' => [
                    'T-Shirts' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85',
                    'Shirts' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=85',
                    'Hoodies' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=900&q=85',
                    'Pants' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=900&q=85',
                    'Sportswear' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=900&q=85',
                    'Jackets' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=900&q=85',
                    'Jeans' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=85',
                    'Shorts' => 'https://images.unsplash.com/photo-1562183241-b937e95585b6?auto=format&fit=crop&w=900&q=85',
                    'Sweaters' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?auto=format&fit=crop&w=900&q=85',
                    'Accessories' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=900&q=85',
                ],
                'women' => [
                    'T-Shirts' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=900&q=85',
                    'Shirts' => 'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=900&q=85',
                    'Hoodies' => 'https://images.unsplash.com/photo-1578681994506-b8f463449011?auto=format&fit=crop&w=900&q=85',
                    'Pants' => 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?auto=format&fit=crop&w=900&q=85',
                    'Sportswear' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=900&q=85',
                    'Dresses' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=85',
                    'Skirts' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=900&q=85',
                    'Jackets' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=900&q=85',
                    'Jeans' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=900&q=85',
                    'Accessories' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=85',
                ],
            ];
            $categories = [];
            $allCategoryNames = array_values(array_unique(array_merge(...array_values($categoryNames))));

            foreach ($categoryNames as $gender => $names) {
                foreach ($names as $name) {
                    $slug = $gender.'-'.str($name)->slug();
                    $categories[$gender][$name] = Category::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'name' => $name,
                            'gender' => $gender,
                            'description' => $name.' for '.$gender.' fashion.',
                            'image_url' => $categoryImages[$gender][$name],
                        ],
                    );
                }
            }

            Product::with('category')
                ->whereIn('gender', ['men', 'women'])
                ->whereHas('category', fn ($query) => $query->whereIn('name', $allCategoryNames))
                ->get()
                ->each(function (Product $product) use ($categories): void {
                    $category = $categories[$product->gender][$product->category->name] ?? null;
                    if ($category) {
                        $product->update(['category_id' => $category->id]);
                    }
                });

            Category::whereIn('slug', array_map(fn (string $name): string => str($name)->slug(), $allCategoryNames))
                ->whereDoesntHave('products')
                ->delete();
        });
    }
}
