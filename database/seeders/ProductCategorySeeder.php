<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

/**
 * calculateboxes.html의 카테고리 구조와 동일하게 등록
 * littleseed, writers, readers, materials
 */
class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'littleseed', 'name' => 'LS SongBook & GS SB', 'sort_order' => 1],
            ['slug' => 'writers', 'name' => 'GrapeSEED Writers', 'sort_order' => 2],
            ['slug' => 'readers', 'name' => 'GrapeSEED Readers', 'sort_order' => 3],
            ['slug' => 'materials', 'name' => 'GrapeSEED Goods', 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            ProductCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }
    }
}
