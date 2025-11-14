<?php

namespace Database\Seeders;

use App\Models\Instrument;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = database_path('csv/products.csv');

        $rows = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $data = [];

        // Első sor fejléc → kihagyjuk
        for ($i = 1; $i < count($rows); $i++) {

            $cols = explode(';', $rows[$i]);

            // CSV oszlopok:
            // id; category; name; description; brand; picture1; picture2; price; quantity

            $data[] = [
                'name'           => $cols[1],
                'description'    => $cols[2],
                'brand'          => $cols[3],
                'price'          => (int)$cols[4],
                'quantity'       => (int)$cols[5],

                'personName'        => null,
                'zipcode'           => null,
                'city'              => null,
                'adress'            => null,
                'phone'             => null,
                'dob'               => null,
                'is_published'      => false,
                'start_date'        => null,
                'scheduled_posting' => null,
                'delivery_time'     => '09:00:00',
                'final_price'       => 0.00,

                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        Instrument::truncate();
        Instrument::insert($data);

        $this->command->info(count($data) . " sor importálva.");
    }
}
