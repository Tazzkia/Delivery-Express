<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PacketDetail;

class PacketDetailSeeder extends Seeder
{
    public function run(): void
    {
        PacketDetail::create([
            'pickup_id' => 1,
            'item_type' => 'Electronics',
            'item_name' => 'Smartphone',
            'weight' => 0.5,
            'height' => 10,
            'width' => 5,
            'length' => 15,
            'amount' => 1500000,
            'service_type' => 'REGULER',
            'message' => 'Handle with care',
        ]);
    }
}
