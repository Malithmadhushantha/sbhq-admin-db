<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\BranchList;
use Illuminate\Support\Facades\Hash;

class SamplePoliceOfficerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get branch IDs
        $adminBranch = BranchList::where('branch_name', 'Admin Branch')->first();
        $transportBranch = BranchList::where('branch_name', 'Transport Branch')->first();

        // Create sample officers
        User::create([
            'rank' => 'PC',
            'regiment_number' => '93037',
            'name_with_initials' => 'SMM Madhushantha',
            'branch_id' => $adminBranch->id,
            'name' => 'S.M.M. Madhushantha',
            'email' => 'madhushantha@sbhq.lk',
            'phone_number' => '0771234567',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'rank' => 'SI',
            'regiment_number' => '85421',
            'name_with_initials' => 'KPR Silva',
            'branch_id' => $transportBranch->id,
            'name' => 'K.P.R. Silva',
            'email' => 'silva@sbhq.lk',
            'phone_number' => '0779876543',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'rank' => 'IP',
            'regiment_number' => '76543',
            'name_with_initials' => 'WMS Perera',
            'branch_id' => $adminBranch->id,
            'name' => 'W.M.S. Perera',
            'email' => 'perera@sbhq.lk',
            'phone_number' => '0785551234',
            'password' => Hash::make('password123'),
        ]);
    }
}
