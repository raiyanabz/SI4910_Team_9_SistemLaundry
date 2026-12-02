<?php

namespace Database\Seeders;

use App\Models\Mesin;
use Illuminate\Database\Seeder;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        if (Mesin::query()->exists()) {
            return;
        }

        $samples = [
            [
                'kode_mesin' => 'MSN-001',
                'merek' => 'LG',
                'model' => 'Giant-C Max Front Load 13 Kg',
            ],
            [
                'kode_mesin' => 'MSN-002',
                'merek' => 'Electrolux',
                'model' => 'myPRO WE170P 8 Kg',
            ],
            [
                'kode_mesin' => 'MSN-003',
                'merek' => 'Speed Queen',
                'model' => 'SWNMN2SP115TW01 Top Load',
            ],
            [
                'kode_mesin' => 'MSN-004',
                'merek' => 'Samsung',
                'model' => 'EcoBubble WF16T6000GP 16 Kg',
            ],
            [
                'kode_mesin' => 'MSN-005',
                'merek' => 'Maytag',
                'model' => 'Commercial Dryer MDG20PN',
            ],
        ];

        foreach ($samples as $sample) {
            Mesin::query()->create($sample);
        }
    }
}
