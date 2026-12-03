<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed sample products.
     */
    public function run(): void
    {
        $creatorId = User::query()->value('id');

        $products = [
            [
                'name' => 'คีย์บอร์ดไร้สาย Mechanical',
                'price' => 2490.00,
                'description' => 'คีย์บอร์ดไร้สายเชื่อมต่อได้ 3 อุปกรณ์ พร้อมไฟ RGB',
                'sub_description' => 'Switch Brown / แบตเตอรี่ 4000mAh',
                'image' => 'app/public/keyboard.webp',
            ],
            [
                'name' => 'เมาส์เกมมิ่งไร้สาย',
                'price' => 1590.00,
                'description' => 'เมาส์น้ำหนักเบา เซ็นเซอร์ความแม่นยำสูง',
                'sub_description' => 'DPI สูงสุด 26000 / น้ำหนัก 58g',
                'image' => 'app/public/mouse.webp',
            ],
            [
                'name' => 'จอมอนิเตอร์ IPS 27 นิ้ว',
                'price' => 6990.00,
                'description' => 'จอภาพความละเอียด QHD รีเฟรชเรต 165Hz',
                'sub_description' => 'HDMI 2.0 x2, DisplayPort 1.4 x1',
                'image' => 'app/public/monitor.webp',
            ],
        ];

        foreach ($products as $product) {
            $productModel = Product::updateOrCreate(
                ['name' => $product['name']],
                [
                    'price' => $product['price'],
                    'description' => $product['description'],
                    'sub_description' => $product['sub_description'],
                    'created_by' => $creatorId,
                ],
            );

            if (! empty($product['image'])) {
                $imagePath = storage_path($product['image']);

                if (file_exists($imagePath)) {
                    $productModel
                        ->addMedia($imagePath)
                        ->preservingOriginal()
                        ->toMediaCollection('image');
                }
            }
        }
    }
}
