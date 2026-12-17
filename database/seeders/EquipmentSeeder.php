<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $items = [
            [
                'code' => 'ELK-001',
                'name' => 'Laptop Kerja ThinkPad X1 Carbon',
                'category_slug' => 'elektronik-komputer',
                'status' => Equipment::STATUS_ACTIVE,
            ],
            [
                'code' => 'ELK-002',
                'name' => 'Printer LaserJet Pro M404dn',
                'category_slug' => 'elektronik-komputer',
                'status' => Equipment::STATUS_ACTIVE,
            ],
            [
                'code' => 'FRN-001',
                'name' => 'Kursi Kerja Ergonomis Mesh',
                'category_slug' => 'furnitur-kantor',
                'status' => Equipment::STATUS_ACTIVE,
            ],
            [
                'code' => 'FRN-002',
                'name' => 'Meja Rapat Kayu 8 Orang',
                'category_slug' => 'furnitur-kantor',
                'status' => Equipment::STATUS_ACTIVE,
            ],
            [
                'code' => 'JAR-001',
                'name' => 'Router Wi-Fi 6 Enterprise',
                'category_slug' => 'jaringan-telekomunikasi',
                'status' => Equipment::STATUS_ACTIVE,
            ],
            [
                'code' => 'RPT-001',
                'name' => 'Proyektor Ruang Rapat Epson',
                'category_slug' => 'perlengkapan-rapat',
                'status' => Equipment::STATUS_INACTIVE,
            ],
        ];

        foreach ($items as $item) {
            $categoryId = $categories[$item['category_slug']] ?? null;
            if (! $categoryId) {
                continue;
            }

            Equipment::updateOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'category_id' => $categoryId,
                    'status' => $item['status'],
                ]
            );
        }
    }
}
