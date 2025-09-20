<?php
namespace Database\Seeders;

use App\Models\Batik;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BatikSeeder extends Seeder
{
    public function run(): void
    {
        $madura = Category::where('name','Batik Madura')->first();
        $bwi    = Category::where('name','Batik Banyuwangi')->first();
        $data = [
            [
                'name' => 'Garis Pagi Sumenep',
                'slug' => Str::slug('Garis Pagi Sumenep'),
                'origin' => 'Sumenep',
                'philosophy' => 'Melambangkan semangat dan ketegasan masyarakat pesisir Madura.',
                'link_ecommerce' => 'https://tokopedia.com/toko-batik-madura',
                'instagram' => 'batik.madura.asli',
                'category_id' => optional($madura)->id,
            ],
            [
                'name' => 'Gajah Oling',
                'slug' => Str::slug('Gajah Oling'),
                'origin' => 'Banyuwangi',
                'philosophy' => 'Simbol kebesaran (gajah) dan keuletan/ketahanan (uling/eling).',
                'link_ecommerce' => 'https://shopee.co.id/batik-banyuwangi',
                'instagram' => 'batik.banyuwangi',
                'category_id' => optional($bwi)->id,
            ],
        ];
        foreach ($data as $it) {
            Batik::updateOrCreate(
                ['slug' => $it['slug']],
                $it
            );
        }
    }
}
