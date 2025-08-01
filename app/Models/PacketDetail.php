<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacketDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'pickup_id',
        'item_type',
        'item_name',
        'weight',
        'height',
        'width',
        'length',
        'amount',
        'service_type',
        'message',
        'total_price'
    ];



    public function pickup()
    {
        return $this->belongsTo(Pickup::class);
    }


    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
