<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarracksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barracks = [
            ['barracks_name_sinhala' => 'මරදාන භට නිවාසය', 'barracks_name_english' => 'Maradana Barracks'],
            ['barracks_name_sinhala' => 'ඇඹුල්දෙණිය භට නිවාසය', 'barracks_name_english' => 'Ambuldeniya Barracks'],
            ['barracks_name_sinhala' => 'වැල්ලවත්ත භට නිවාසය', 'barracks_name_english' => 'Wellawatta Barracks'],
            ['barracks_name_sinhala' => 'පාගොඩ භට නිවාසය', 'barracks_name_english' => 'Pagoda Barracks'],
            ['barracks_name_sinhala' => 'පාමංකඩ භට නිවාසය', 'barracks_name_english' => 'Pamankada Barracks'],
            ['barracks_name_sinhala' => 'කුරුඳුවත්ත භට නිවාසය', 'barracks_name_english' => 'Kuruduwatta Barracks'],
            ['barracks_name_sinhala' => 'ගණකාධිකාරී කාර්යාලය භට නිවාසය', 'barracks_name_english' => 'Accounts Office Barracks'],
        ];

        foreach ($barracks as $barrack) {
            \App\Models\Barracks::create($barrack);
        }
    }
}
