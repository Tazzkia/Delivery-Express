<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'packet_detail_id',
        'method',
        'shipping_fee',
        'service_fee',
        'total',
        'status',
        'order_number',
    ];


    public function packetDetail()
    {
        return $this->belongsTo(PacketDetail::class);
    }
}
