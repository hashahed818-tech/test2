<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'programming'],
            ['name' => 'mathematics'],
            ['name' => 'Networking'],
            ['name' => 'CyberSecurity'],
            ['name' => 'DataBases'],
            ['name' => 'Phisics'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']] 
                
            );
        }
    }
    
}