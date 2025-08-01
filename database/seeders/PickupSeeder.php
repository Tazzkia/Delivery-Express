<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pickup;

class PickupSeeder extends Seeder
{
    public function run(): void
    {
        Pickup::create([
            'user_id' => 1,
            'recipient_name' => 'Faza Rama',
            'recipient_phone' => '081234567890',
            'recipient_address' => 'Jl. Contoh Alamat, Bandung',
        ]);
    }
}
