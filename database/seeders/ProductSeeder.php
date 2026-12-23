<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Variant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call(CategorySeeder::class);
            $categories = Category::whereIn('gender', ['men', 'women'])->get()->keyBy(fn (Category $category): string => $category->gender.'|'.$category->name);

            $products = [
                [
                    'sku' => 'KAKA-TS-001',
                    'name' => "Men's Oversized Vintage T-Shirt",
                    'category' => 'T-Shirts',
                    'price' => 24.00,
                    'discount_price' => 19.00,
                    'stock' => 72,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Black', 'White', 'Olive'],
                    'description' => 'A relaxed heavyweight cotton tee with a soft washed finish and an easy, oversized fit.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-TS-002',
                    'name' => "Women's Boxy Cotton Crop T-Shirt",
                    'category' => 'T-Shirts',
                    'price' => 20.00,
                    'discount_price' => null,
                    'stock' => 54,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['White', 'Black', 'Beige'],
                    'description' => 'A breathable cotton jersey crop tee with a clean neckline and a softly structured silhouette.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SH-001',
                    'name' => "Men's Classic Oxford Button-Down",
                    'category' => 'Shirts',
                    'price' => 42.00,
                    'discount_price' => 36.00,
                    'stock' => 60,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['White', 'Navy', 'Light Blue'],
                    'description' => 'A versatile cotton Oxford with a button-down collar, subtle texture, and a comfortable regular fit.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SH-002',
                    'name' => "Women's Linen-Blend Relaxed Shirt",
                    'category' => 'Shirts',
                    'price' => 38.00,
                    'discount_price' => null,
                    'stock' => 48,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['White', 'Beige', 'Olive'],
                    'description' => 'A lightweight linen-blend shirt with a gently relaxed drape, ideal for warm-weather layering.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SH-003',
                    'name' => "Men's Brushed Cotton Flannel Shirt",
                    'category' => 'Shirts',
                    'price' => 46.00,
                    'discount_price' => 39.00,
                    'stock' => 42,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Navy', 'Olive', 'Brown'],
                    'description' => 'Soft brushed cotton and a timeless check pattern make this button-front shirt an easy layering staple.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SH-004',
                    'name' => "Women's Poplin Everyday Shirt",
                    'category' => 'Shirts',
                    'price' => 34.00,
                    'discount_price' => null,
                    'stock' => 66,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['White', 'Navy', 'Pink'],
                    'description' => 'Crisp, breathable poplin and understated details give this everyday shirt a polished finish.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-HD-001',
                    'name' => "Men's Heavyweight Fleece Hoodie",
                    'category' => 'Hoodies',
                    'price' => 62.00,
                    'discount_price' => 54.00,
                    'stock' => 45,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Black', 'Navy', 'Gray'],
                    'description' => 'A warm heavyweight fleece pullover with a roomy hood, ribbed trim, and a soft brushed interior.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-HD-002',
                    'name' => "Women's Cropped Zip Hoodie",
                    'category' => 'Hoodies',
                    'price' => 52.00,
                    'discount_price' => null,
                    'stock' => 39,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Beige', 'Black', 'Gray'],
                    'description' => 'A soft zip-through layer with a modern cropped shape, adjustable hood, and practical front pockets.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-HD-003',
                    'name' => "Men's French Terry Pullover Hoodie",
                    'category' => 'Hoodies',
                    'price' => 48.00,
                    'discount_price' => 42.00,
                    'stock' => 57,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Olive', 'Black', 'Navy'],
                    'description' => 'Midweight French terry brings breathable comfort to this everyday pullover, finished with a clean front pocket.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-HD-004',
                    'name' => "Women's Brushed Fleece Hoodie",
                    'category' => 'Hoodies',
                    'price' => 44.00,
                    'discount_price' => null,
                    'stock' => 51,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Pink', 'Beige', 'White'],
                    'description' => 'A cozy brushed-fleece layer with a relaxed shoulder and an adjustable drawstring hood.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-PT-001',
                    'name' => "Men's Slim Fit Chino Pants",
                    'category' => 'Pants',
                    'price' => 49.00,
                    'discount_price' => 42.00,
                    'stock' => 63,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Beige', 'Navy', 'Olive'],
                    'description' => 'Stretch cotton twill and a streamlined leg make these chinos a comfortable choice from workdays to weekends.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-PT-002',
                    'name' => "Women's High-Rise Wide-Leg Trousers",
                    'category' => 'Pants',
                    'price' => 54.00,
                    'discount_price' => null,
                    'stock' => 36,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Black', 'Beige', 'Navy'],
                    'description' => 'Fluid wide legs and a flattering high rise bring easy movement and a refined look to these trousers.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-PT-003',
                    'name' => "Men's Cargo Streetwear Pants",
                    'category' => 'Pants',
                    'price' => 58.00,
                    'discount_price' => 51.00,
                    'stock' => 45,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Olive', 'Black', 'Khaki'],
                    'description' => 'Durable cotton-blend cargo pants with utility pockets, an adjustable waist, and a relaxed streetwear fit.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-PT-004',
                    'name' => "Women's Straight-Leg Denim Jeans",
                    'category' => 'Pants',
                    'price' => 56.00,
                    'discount_price' => null,
                    'stock' => 75,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Blue', 'Black', 'Light Blue'],
                    'description' => 'Classic straight-leg jeans in comfortable denim with a timeless wash and versatile everyday styling.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SP-001',
                    'name' => "Men's Athletic Running Shorts",
                    'category' => 'Sportswear',
                    'price' => 28.00,
                    'discount_price' => 23.00,
                    'stock' => 90,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Black', 'Navy', 'Gray'],
                    'description' => 'Lightweight, quick-drying running shorts with a comfortable elastic waist and secure side pockets.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SP-002',
                    'name' => "Women's High-Waisted Training Leggings",
                    'category' => 'Sportswear',
                    'price' => 42.00,
                    'discount_price' => null,
                    'stock' => 84,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Black', 'Navy', 'Olive'],
                    'description' => 'Supportive stretch leggings with a high-rise waistband and smooth fabric for training or everyday wear.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SP-003',
                    'name' => "Men's Performance Training T-Shirt",
                    'category' => 'Sportswear',
                    'price' => 26.00,
                    'discount_price' => 21.00,
                    'stock' => 105,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Black', 'White', 'Navy'],
                    'description' => 'A soft, breathable training tee with moisture-wicking comfort and an athletic everyday fit.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SP-004',
                    'name' => "Women's Studio Support Sports Bra",
                    'category' => 'Sportswear',
                    'price' => 32.00,
                    'discount_price' => null,
                    'stock' => 57,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Black', 'White', 'Pink'],
                    'description' => 'A comfortable medium-support sports bra with smooth stretch fabric and a secure studio-ready fit.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SP-005',
                    'name' => "Men's Tapered Training Joggers",
                    'category' => 'Sportswear',
                    'price' => 47.00,
                    'discount_price' => 40.00,
                    'stock' => 54,
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'colors' => ['Black', 'Gray', 'Navy'],
                    'description' => 'Soft stretch joggers with a tapered leg, adjustable drawcord, and convenient zip pockets.',
                    'image' => '',
                ],
                [
                    'sku' => 'KAKA-SP-006',
                    'name' => "Women's Lightweight Running Jacket",
                    'category' => 'Sportswear',
                    'price' => 65.00,
                    'discount_price' => 58.00,
                    'stock' => 30,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                    'colors' => ['Black', 'Navy', 'Olive'],
                    'description' => 'A lightweight, packable running layer with a breathable feel and practical full-zip coverage.',
                    'image' => '',
                ],
            ];

            foreach ($products as $attributes) {
                $product = Product::updateOrCreate(
                    ['sku' => $attributes['sku']],
                    [
                        'category_id' => $categories[(str_starts_with($attributes['name'], "Men's") ? 'men' : 'women').'|'.$attributes['category']]->id,
                        'gender' => str_starts_with($attributes['name'], "Men's") ? 'men' : 'women',
                        'name' => $attributes['name'],
                        'slug' => Str::slug($attributes['name']),
                        'price' => $attributes['price'],
                        'discount_price' => $attributes['discount_price'],
                        'stock' => $attributes['stock'],
                        'sizes' => $attributes['sizes'],
                        'colors' => $attributes['colors'],
                        'description' => $attributes['description'],
                        'image' => $attributes['image'],
                        'is_active' => true,
                    ],
                );

                $variantCount = count($attributes['sizes']) * count($attributes['colors']);
                $baseStock = intdiv($attributes['stock'], $variantCount);
                $remainingStock = $attributes['stock'] % $variantCount;

                foreach ($attributes['sizes'] as $size) {
                    foreach ($attributes['colors'] as $color) {
                        $variantStock = $baseStock + ($remainingStock > 0 ? 1 : 0);
                        $remainingStock--;

                        Variant::updateOrCreate(
                            ['product_id' => $product->id, 'size' => $size, 'color' => $color],
                            ['stock' => $variantStock, 'price' => null],
                        );
                    }
                }
            }
        });
    }
}
