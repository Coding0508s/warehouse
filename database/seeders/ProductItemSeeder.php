<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Models\ProductItem;
use Illuminate\Database\Seeder;

/**
 * 교재 품목 관리: Student Book + Writer + Reader 품목 등록
 * - littleseed: SB (이미지 품목표)
 * - writers: Writer (U03S-WT-400 ~ U40S-WT-400)
 * - readers: Reader (U11S-RD-400 ~ U40S-RD-400, Unit 16~20: RD1/RD2)
 * - items_per_box: 박스당 수량 (기본 50)
 */
class ProductItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ProductCategory::all()->keyBy('slug');
        if ($categories->isEmpty()) {
            $this->command->warn('Run ProductCategorySeeder first.');
            return;
        }

        $defaultPerBox = 50;
        $data = [
            'littleseed' => [
                ['code' => 'LS1S-SB-400', 'name' => 'LittleSEED 1 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS2S-SB-400', 'name' => 'LittleSEED 2 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS3S-SB-400', 'name' => 'LittleSEED 3 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS4S-SB-400', 'name' => 'LittleSEED 4 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS5S-SB-400', 'name' => 'LittleSEED 5 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS6S-SB-400', 'name' => 'LittleSEED 6 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS7S-SB-400', 'name' => 'LittleSEED 7 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'LS8S-SB-400', 'name' => 'LittleSEED 8 Songbook', 'quantity' => $defaultPerBox],
                ['code' => 'U01S-SB-400', 'name' => 'Unit 1 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U02S-SB-400', 'name' => 'Unit 2 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U03S-SB-400', 'name' => 'Unit 3 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U04S-SB-400', 'name' => 'Unit 4 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U05S-SB-400', 'name' => 'Unit 5 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U06S-SB-400', 'name' => 'Unit 6 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U07S-SB-400', 'name' => 'Unit 7 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U08S-SB-400', 'name' => 'Unit 8 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U09S-SB-400', 'name' => 'Unit 9 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U10S-SB-400', 'name' => 'Unit 10 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U11S-SB-400', 'name' => 'Unit 11 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U12S-SB-400', 'name' => 'Unit 12 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U13S-SB-400', 'name' => 'Unit 13 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U14S-SB-400', 'name' => 'Unit 14 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U15S-SB-400', 'name' => 'Unit 15 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U16S-SB-400', 'name' => 'Unit 16 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U16S-SB-420', 'name' => 'Unit 16 Writing Fun Supplemental Workbook', 'quantity' => $defaultPerBox],
                ['code' => 'U17S-SB-400', 'name' => 'Unit 17 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U17S-SB-410', 'name' => 'Unit 17 REP Student Book(No Writing Fun)', 'quantity' => $defaultPerBox],
                ['code' => 'U17S-SB-420', 'name' => 'Unit 17 Writing Fun Supplemental Workbook', 'quantity' => $defaultPerBox],
                ['code' => 'U18S-SB-400', 'name' => 'Unit 18 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U18S-SB-410', 'name' => 'Unit 18 REP Student Book(No Writing Fun)', 'quantity' => $defaultPerBox],
                ['code' => 'U18S-SB-420', 'name' => 'Unit 18 Writing Fun Supplemental Workbook', 'quantity' => $defaultPerBox],
                ['code' => 'U19S-SB-400', 'name' => 'Unit 19 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U19S-SB-410', 'name' => 'Unit 19 REP Student Book(No Writing Fun)', 'quantity' => $defaultPerBox],
                ['code' => 'U19S-SB-420', 'name' => 'Unit 19 Writing Fun Supplemental Workbook', 'quantity' => $defaultPerBox],
                ['code' => 'U20S-SB-400', 'name' => 'Unit 20 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U20S-SB-410', 'name' => 'Unit 20 REP Student Book(No Writing Fun)', 'quantity' => $defaultPerBox],
                ['code' => 'U20S-SB-420', 'name' => 'Unit 20 Writing Fun Supplemental Workbook', 'quantity' => $defaultPerBox],
                ['code' => 'U21S-SB-400', 'name' => 'Unit 21 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U22S-SB-400', 'name' => 'Unit 22 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U23S-SB-400', 'name' => 'Unit 23 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U24S-SB-400', 'name' => 'Unit 24 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U25S-SB-400', 'name' => 'Unit 25 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U26S-SB-400', 'name' => 'Unit 26 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U27S-SB-400', 'name' => 'Unit 27 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U28S-SB-400', 'name' => 'Unit 28 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U29S-SB-400', 'name' => 'Unit 29 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U30S-SB-400', 'name' => 'Unit 30 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U31S-SB-400', 'name' => 'Unit 31 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U32S-SB-400', 'name' => 'Unit 32 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U33S-SB-400', 'name' => 'Unit 33 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U34S-SB-400', 'name' => 'Unit 34 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U35S-SB-400', 'name' => 'Unit 35 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U36S-SB-400', 'name' => 'Unit 36 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U37S-SB-400', 'name' => 'Unit 37 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U38S-SB-400', 'name' => 'Unit 38 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U39S-SB-400', 'name' => 'Unit 39 REP Student Book', 'quantity' => $defaultPerBox],
                ['code' => 'U40S-SB-400', 'name' => 'Unit 40 REP Student Book', 'quantity' => $defaultPerBox],
            ],
            'writers' => [
                ['code' => 'U03S-WT-400', 'name' => 'Unit 3 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U04S-WT-400', 'name' => 'Unit 4 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U05S-WT-400', 'name' => 'Unit 5 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U06S-WT-400', 'name' => 'Unit 6 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U07S-WT-400', 'name' => 'Unit 7 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U08S-WT-400', 'name' => 'Unit 8 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U09S-WT-400', 'name' => 'Unit 9 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U10S-WT-400', 'name' => 'Unit 10 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U11S-WT-400', 'name' => 'Unit 11 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U12S-WT-400', 'name' => 'Unit 12 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U13S-WT-400', 'name' => 'Unit 13 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U14S-WT-400', 'name' => 'Unit 14 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U15S-WT-400', 'name' => 'Unit 15 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U16S-WT-400', 'name' => 'Unit 16 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U17S-WT-400', 'name' => 'Unit 17 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U18S-WT-400', 'name' => 'Unit 18 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U19S-WT-400', 'name' => 'Unit 19 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U20S-WT-400', 'name' => 'Unit 20 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U21S-WT-400', 'name' => 'Unit 21 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U22S-WT-400', 'name' => 'Unit 22 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U23S-WT-400', 'name' => 'Unit 23 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U24S-WT-400', 'name' => 'Unit 24 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U25S-WT-400', 'name' => 'Unit 25 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U26S-WT-400', 'name' => 'Unit 26 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U27S-WT-400', 'name' => 'Unit 27 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U28S-WT-400', 'name' => 'Unit 28 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U29S-WT-400', 'name' => 'Unit 29 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U30S-WT-400', 'name' => 'Unit 30 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U31S-WT-400', 'name' => 'Unit 31 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U32S-WT-400', 'name' => 'Unit 32 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U33S-WT-400', 'name' => 'Unit 33 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U34S-WT-400', 'name' => 'Unit 34 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U35S-WT-400', 'name' => 'Unit 35 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U36S-WT-400', 'name' => 'Unit 36 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U37S-WT-400', 'name' => 'Unit 37 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U38S-WT-400', 'name' => 'Unit 38 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U39S-WT-400', 'name' => 'Unit 39 Writer', 'quantity' => $defaultPerBox],
                ['code' => 'U40S-WT-400', 'name' => 'Unit 40 Writer', 'quantity' => $defaultPerBox],
            ],
            'readers' => [
                ['code' => 'U11S-RD-400', 'name' => 'Unit 11 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U12S-RD-400', 'name' => 'Unit 12 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U13S-RD-400', 'name' => 'Unit 13 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U14S-RD-400', 'name' => 'Unit 14 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U15S-RD-400', 'name' => 'Unit 15 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U16S-RD1-400', 'name' => 'Unit 16 Reader I', 'quantity' => $defaultPerBox],
                ['code' => 'U16S-RD2-400', 'name' => 'Unit 16 Reader II', 'quantity' => $defaultPerBox],
                ['code' => 'U17S-RD1-400', 'name' => 'Unit 17 Reader I', 'quantity' => $defaultPerBox],
                ['code' => 'U17S-RD2-400', 'name' => 'Unit 17 Reader II', 'quantity' => $defaultPerBox],
                ['code' => 'U18S-RD1-400', 'name' => 'Unit 18 Reader I', 'quantity' => $defaultPerBox],
                ['code' => 'U18S-RD2-400', 'name' => 'Unit 18 Reader II', 'quantity' => $defaultPerBox],
                ['code' => 'U19S-RD1-400', 'name' => 'Unit 19 Reader I', 'quantity' => $defaultPerBox],
                ['code' => 'U19S-RD2-400', 'name' => 'Unit 19 Reader II', 'quantity' => $defaultPerBox],
                ['code' => 'U20S-RD1-400', 'name' => 'Unit 20 Reader I', 'quantity' => $defaultPerBox],
                ['code' => 'U20S-RD2-400', 'name' => 'Unit 20 Reader II', 'quantity' => $defaultPerBox],
                ['code' => 'U21S-RD-400', 'name' => 'Unit 21 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U22S-RD-400', 'name' => 'Unit 22 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U23S-RD-400', 'name' => 'Unit 23 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U24S-RD-400', 'name' => 'Unit 24 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U25S-RD-400', 'name' => 'Unit 25 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U26S-RD-400', 'name' => 'Unit 26 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U27S-RD-400', 'name' => 'Unit 27 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U28S-RD-400', 'name' => 'Unit 28 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U29S-RD-400', 'name' => 'Unit 29 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U30S-RD-400', 'name' => 'Unit 30 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U31S-RD-400', 'name' => 'Unit 31 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U32S-RD-400', 'name' => 'Unit 32 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U33S-RD-400', 'name' => 'Unit 33 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U34S-RD-400', 'name' => 'Unit 34 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U35S-RD-400', 'name' => 'Unit 35 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U36S-RD-400', 'name' => 'Unit 36 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U37S-RD-400', 'name' => 'Unit 37 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U38S-RD-400', 'name' => 'Unit 38 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U39S-RD-400', 'name' => 'Unit 39 Reader', 'quantity' => $defaultPerBox],
                ['code' => 'U40S-RD-400', 'name' => 'Unit 40 Reader', 'quantity' => $defaultPerBox],
            ],
        ];

        $allCodes = [];
        foreach ($data as $slug => $items) {
            $category = $categories->get($slug);
            if (!$category) {
                continue;
            }
            foreach ($items as $row) {
                $allCodes[] = $row['code'];
                ProductItem::updateOrCreate(
                    ['code' => $row['code']],
                    [
                        'name' => $row['name'],
                        'items_per_box' => $row['quantity'],
                        'product_category_id' => $category->id,
                    ]
                );
            }
        }

        // 시더에 없는 기존 품목만 삭제 (SB + Writer 목록은 유지)
        if (!empty($allCodes)) {
            ProductItem::whereNotIn('code', $allCodes)->delete();
        }
    }
}
