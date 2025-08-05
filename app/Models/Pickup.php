<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pickup extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'shipping_status',
    ];

    // Status transition map
    public static function statusMap(): array
    {
        return [
            'Shipping' => ['next' => 'Pickup', 'label' => 'ACCEPT'],
            'Pickup' => ['next' => 'Arrived', 'label' => 'ARRIVED'],
            'Arrived' => ['next' => 'Done', 'label' => 'DONE'],
            'Done' => ['next' => null, 'label' => 'COMPLETED'],
        ];
    }

    // Dapatkan status berikutnya
    public function nextStatus()
    {
        $current = $this->shipping_status ?? 'Shipping';

        return self::statusMap()[$current]['next'] ?? null;
    }

    // Dapatkan label tombol
    public function statusLabel()
    {
        $current = $this->shipping_status ?? 'Shipping';

        return self::statusMap()[$current]['label'] ?? 'ACCEPT';
    }

    // Dapatkan apakah tombol bisa ditekan
    public function isStatusFinal(): bool
    {
        return $this->shipping_status === 'Done';
    }

    // app/Models/Pickup.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }



    public function packetDetail()
    {
        return $this->hasOne(PacketDetail::class);
    }

    public $timestamps = true;
}
