<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Batik Madura',     'description' => 'Motif tegas, warna kontras.'],
            ['name' => 'Batik Banyuwangi', 'description' => 'Motif Gajah Oling dll.'],
            ['name' => 'Batik Sidoarjo',   'description' => 'Motif udang/bandeng.'],
            ['name' => 'Batik Tuban',      'description' => 'Gedog, tenun + batik.'],
            ['name' => 'Batik Malang',     'description' => 'Motif Tugu, singa Arema.'],
            ['name' => 'Batik Ponorogo',   'description' => 'Motif Reog.'],
        ];
        foreach ($items as $it) {
            Category::updateOrCreate(
                ['slug' => Str::slug($it['name'])],
                ['name' => $it['name'], 'slug' => Str::slug($it['name']), 'description' => $it['description']]
            );
        }
    }
}
