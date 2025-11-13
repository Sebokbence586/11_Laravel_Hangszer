<?php

namespace Database\Seeders;
use App\Models\Instrument;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class InstrumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    //$data: Felöltés fájlból (database/csv/produts.csv)


    public function run(): void
    {
        //
       $filePath = database_path('csv/products.csv');
        $data = [];
        $rows = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        for ($i = 1; $i < count($rows); $i++) {
        $cols = explode(';', $rows[$i]);
         $data[] = [
             'name' => $cols[1],
             'description' => $cols[2],
             'brand' => $cols[3],
             'price' => $cols[4],             
             'quantity' => $cols[5]         

    
    ]; 
    
}   

if (Instrument::count() === 0) {
            Instrument::insert($data);
            $this->command->info(count($data) . " sor importálva.");
        } else {
            $this->command->warn("A tábla nem üres, nem töltöttem újra.");
        }
         ini_set('memory_limit', '256M');
        Instrument::factory()->count(10000)->create();
    } 
    
}
