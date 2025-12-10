<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'order_id', 'promo_id',
     'quantity', 'total_price', 'date', 'actived'];

     public function payment() {
        return $this->hasOne(Payment::class);
    }

    public function promo() {
        return $this->belongsTo(Promo::class);
    }

    public function order()
         {
             return $this->belongsTo(Order::class);
         }
}
