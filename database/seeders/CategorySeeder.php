<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Corruption',
                'description' => 'Report corruption incidents, bribery, and government misconduct',
                'icon' => 'scale',
            ],
            [
                'name' => 'Infrastructure',
                'description' => 'Roads, bridges, buildings, streetlights, drainage systems',
                'icon' => 'building',
            ],
            [
                'name' => 'Disaster',
                'description' => 'Flooding, typhoon damage, emergency response needs',
                'icon' => 'cloud-rain',
            ],
            [
                'name' => 'Garbage',
                'description' => 'Waste management, illegal dumping, cleanliness issues',
                'icon' => 'trash',
            ],
            [
                'name' => 'Public Safety',
                'description' => 'Crime, accidents, security concerns, hazardous areas',
                'icon' => 'shield',
            ],
            [
                'name' => 'Others',
                'description' => 'Other concerns not listed above',
                'icon' => 'file-text',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
