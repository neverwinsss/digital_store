<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title' => 'Windows 11 Pro Key',
                'description' => 'Цифровой ключ активации Windows 11 Pro. Выдача после подтверждения заказа администратором.',
                'price' => 999.00,
                'image_url' => 'https://placehold.co/600x400?text=Windows+11+Pro',
                'delivery_text' => 'Ключ: WIN11-DEMO-KEY-0001. Инструкция: Параметры → Система → Активация.',
                'stock' => 10,
            ],
            [
                'title' => 'Adobe Photoshop Presets Pack',
                'description' => 'Набор цифровых пресетов и LUT для обработки фотографий.',
                'price' => 499.00,
                'image_url' => 'https://placehold.co/600x400?text=Photoshop+Presets',
                'delivery_text' => 'Ссылка на скачивание: https://example.com/download/photoshop-presets.zip',
                'stock' => 99,
            ],
            [
                'title' => 'Steam Gift Card 1000 RUB',
                'description' => 'Цифровая подарочная карта Steam. Код выдаётся после проверки оплаты.',
                'price' => 1190.00,
                'image_url' => 'https://placehold.co/600x400?text=Steam+Card',
                'delivery_text' => 'Код: STEAM-DEMO-CODE-1000. Активируйте в аккаунте Steam.',
                'stock' => 25,
            ],
            [
                'title' => 'Курс Laravel Basics',
                'description' => 'Доступ к архиву с уроками по основам Laravel и MVC.',
                'price' => 1490.00,
                'image_url' => 'https://placehold.co/600x400?text=Laravel+Course',
                'delivery_text' => 'Ссылка: https://example.com/download/laravel-basics.zip Пароль: laravel-demo',
                'stock' => 100,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => Str::slug($product['title'])],
                $product + ['is_active' => true]
            );
        }
    }
}
