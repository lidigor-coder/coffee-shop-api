<?php

namespace Database\Seeders;

use App\Enums\ModifierType;
use App\Models\Category;
use App\Models\CoffeeShop;
use App\Models\Modifier;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Категории с макета
        $categories = [
            ['name' => 'Hot Coffee', 'slug' => 'hot-coffee', 'sort_order' => 1],
            ['name' => 'Cold Coffee', 'slug' => 'cold-coffee', 'sort_order' => 2],
            ['name' => 'Cup Coffee', 'slug' => 'cup-coffee', 'sort_order' => 3],
            ['name' => 'Dessert', 'slug' => 'dessert', 'sort_order' => 4],
            ['name' => 'Coffee Beans', 'slug' => 'coffee-beans', 'sort_order' => 5],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 2. Модификаторы
        $modifiersData = [
            ['type' => ModifierType::Size, 'name' => '250 мл (S)', 'price_adjustment' => 0.00, 'is_multiple' => false],
            ['type' => ModifierType::Size, 'name' => '350 мл (M)', 'price_adjustment' => 1.50, 'is_multiple' => false],
            ['type' => ModifierType::Size, 'name' => '450 мл (L)', 'price_adjustment' => 2.50, 'is_multiple' => false],
            ['type' => ModifierType::Milk, 'name' => 'Обычное молоко', 'price_adjustment' => 0.00, 'is_multiple' => false],
            ['type' => ModifierType::Milk, 'name' => 'Овсяное молоко', 'price_adjustment' => 1.20, 'is_multiple' => false],
            ['type' => ModifierType::Milk, 'name' => 'Кокосовое молоко', 'price_adjustment' => 1.50, 'is_multiple' => false],
            ['type' => ModifierType::Syrup, 'name' => 'Сироп Солёная карамель', 'price_adjustment' => 0.80, 'is_multiple' => true],
            ['type' => ModifierType::Syrup, 'name' => 'Сироп Ваниль', 'price_adjustment' => 0.80, 'is_multiple' => true],
            ['type' => ModifierType::Syrup, 'name' => 'Сироп Лесной орех', 'price_adjustment' => 0.80, 'is_multiple' => true],
        ];

        $modifierIds = [];
        foreach ($modifiersData as $mod) {
            $modifier = Modifier::updateOrCreate(
                ['type' => $mod['type'], 'name' => $mod['name']],
                $mod
            );
            $modifierIds[] = $modifier->id;
        }

        // 3. Товары с макета
        $productsData = [
            [
                'category_slug' => 'hot-coffee',
                'name' => 'Lungo Coffee',
                'slug' => 'lungo-coffee',
                'description' => 'Насыщенный эспрессо с увеличенным объёмом воды и мягкой горчинкой.',
                'base_price' => 6.50,
                'is_customizable' => true,
                'is_special' => true,
            ],
            [
                'category_slug' => 'cold-coffee',
                'name' => 'Dalgona Coffee',
                'slug' => 'dalgona-coffee',
                'description' => 'Взбитая кофейная пенка на холодном молоке со льдом.',
                'base_price' => 8.90,
                'is_customizable' => true,
                'is_special' => true,
            ],
            [
                'category_slug' => 'cold-coffee',
                'name' => 'Iced Coffee',
                'slug' => 'iced-coffee',
                'description' => 'Освежающий холодный кофе с кубиками льда и нежным послевкусием.',
                'base_price' => 7.50,
                'is_customizable' => true,
                'is_special' => true,
            ],
            [
                'category_slug' => 'cup-coffee',
                'name' => 'Filter Coffee',
                'slug' => 'filter-coffee',
                'description' => 'Классический фильтр-кофе из отборной арабики светлой обжарки.',
                'base_price' => 5.90,
                'is_customizable' => true,
                'is_special' => true,
            ],
            [
                'category_slug' => 'dessert',
                'name' => 'Gulab Jamun',
                'slug' => 'gulab-jamun',
                'description' => 'Традиционный нежный десерт в пряном кардамоновом сиропе.',
                'base_price' => 7.00,
                'is_customizable' => false,
                'is_special' => true,
            ],
            [
                'category_slug' => 'dessert',
                'name' => 'Chocolate Tiramisu',
                'slug' => 'chocolate-tiramisu',
                'description' => 'Воздушный крем маскарпоне с савоярди и тёмным какао.',
                'base_price' => 9.50,
                'is_customizable' => false,
                'is_special' => true,
            ],
            [
                'category_slug' => 'dessert',
                'name' => 'Churros',
                'slug' => 'churros',
                'description' => 'Хрустящие заварные палочки с корицей и тёплым шоколадом.',
                'base_price' => 8.00,
                'is_customizable' => false,
                'is_special' => true,
            ],
            [
                'category_slug' => 'coffee-beans',
                'name' => 'Ethiopia Yirgacheffe (250 г)',
                'slug' => 'ethiopia-yirgacheffe-250g',
                'description' => 'Зерновой кофе 100% арабика с нотами жасмина, бергамота и персика.',
                'base_price' => 28.00,
                'is_customizable' => false,
                'is_special' => false,
            ],
        ];

        $shops = CoffeeShop::all();

        foreach ($productsData as $item) {
            $category = $categoryModels[$item['category_slug']];
            unset($item['category_slug']);

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['category_id' => $category->id])
            );

            // Привязываем модификаторы только к кастомизируемым напиткам
            if ($product->is_customizable) {
                $product->modifiers()->sync($modifierIds);
            }

            // Привязываем наличие по точкам (Чуррос ставим в стоп-лист на 2-й точке)
            foreach ($shops as $index => $shop) {
                $isAvailable = !($index === 1 && $product->slug === 'churros');
                $shop->products()->syncWithoutDetaching([
                    $product->id => ['is_available' => $isAvailable],
                ]);
            }
        }
    }
}
