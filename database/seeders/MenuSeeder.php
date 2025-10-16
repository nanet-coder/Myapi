<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\Item;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'កម្សាន្ត',
            'បច្ចេកវិទ្យា',
            'កីឡា',
            'សង្គម',
          
        ];

        foreach ($menus as $menuName) {
            $menu = Menu::create(['name' => $menuName]);

            // Create 3 sample items for each menu
            for ($i = 1; $i <= 3; $i++) {
                $menu->items()->create([
                    'title' => "អត្ថបទ $i របស់ $menuName",
                    'description' => "$menuName - អត្ថបទបរិយាយលេខ $i",
                ]);
            }
        }
    }
}
