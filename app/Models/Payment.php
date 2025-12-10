<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = ['cart_id', 'qrcode', 'booked_date', 'paid_date', 'status'];

    public function cart(){
        return $this->belongsTo(Cart::class);
    }
}
