<?php

namespace Database\Seeders;

use App\Models\DeliveryLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeliveryLogSeeder extends Seeder
{
    public function run(): void
    {
        $citizens = User::where('role', 'citizen')->get();

        foreach ($citizens as $citizen) {
            DeliveryLog::firstOrCreate(
                ['batch_code' => 'BATCH-' . $citizen->id . '-101'],
                [
                    'user_id' => $citizen->id,
                    'package_summary' => 'Standard Relief Kit (10kg Rice, 5L Drinking Water, 2 Blankets)',
                    'dispatch_hub' => 'Badda Regional Supply Hub',
                    'delivery_status' => 'in_transit',
                    'dispatched_at' => now()->subHours(3),
                ]
            );

            DeliveryLog::firstOrCreate(
                ['batch_code' => 'BATCH-' . $citizen->id . '-102'],
                [
                    'user_id' => $citizen->id,
                    'package_summary' => 'Emergency First-Aid & Hygiene Pack (ORS, Bandages, Water Purification Tabs)',
                    'dispatch_hub' => 'Gulshan Relief Depot',
                    'delivery_status' => 'in_transit',
                    'dispatched_at' => now()->subHours(1),
                ]
            );
        }
    }
}
