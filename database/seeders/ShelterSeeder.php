<?php

namespace Database\Seeders;

use App\Models\Shelter;
use Illuminate\Database\Seeder;

class ShelterSeeder extends Seeder
{
    public function run(): void
    {
        $shelters = [
            [
                'name' => 'Badda High School Rescue Camp',
                'ward_zone' => 'Ward 21 - Badda',
                'address' => 'North Badda Main Road, Dhaka',
                'total_capacity' => 200,
                'available_slots' => 145,
                'is_active' => true,
                'facilities' => 'Medical Booth, Clean Water, Infant Care',
            ],
            [
                'name' => 'Gulshan Community Relief Center',
                'ward_zone' => 'Ward 19 - Gulshan',
                'address' => 'Road 45, Gulshan-2, Dhaka',
                'total_capacity' => 150,
                'available_slots' => 60,
                'is_active' => true,
                'facilities' => 'Emergency Food Kitchen, Backup Generator',
            ],
            [
                'name' => 'Rampura Technical Shelter Hub',
                'ward_zone' => 'Ward 22 - Rampura',
                'address' => 'East Rampura DIT Road, Dhaka',
                'total_capacity' => 120,
                'available_slots' => 18,
                'is_active' => true,
                'facilities' => 'First Aid, Elderly Priority Wing',
            ],
        ];

        foreach ($shelters as $shelter) {
            Shelter::firstOrCreate(['name' => $shelter['name']], $shelter);
        }
    }
}
