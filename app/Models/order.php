<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_date', 'status', 'total_price', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);

    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function orderRows()
{
    return $this->hasMany(OrderRow::class);
}
}
