<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = ['price', 'in_effect_date', 'sneaker_id'];

public function sneaker()
{
    return $this->belongsTo(Sneaker::class);
}
}
