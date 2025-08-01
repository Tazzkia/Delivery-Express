<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Payment::create([
            'packet_detail_id' => 1,
            'method' => 'GOPAY',
            'shipping_fee' => 10000,
            'service_fee' => 500,
            'total' => 10500,
            'status' => 'PAID',
        ]);
    }
}
