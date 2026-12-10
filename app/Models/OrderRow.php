<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderRow extends Model
{
    protected $fillable = ['order_id', 'sneaker_id', 'quantity', 'price'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sneaker()
    {
        return $this->belongsTo(Sneaker::class);
    }
}