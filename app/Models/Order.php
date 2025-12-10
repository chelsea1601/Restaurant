<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = ['store_id', 'menu_id', 'price'];

    public function store(){
        return $this->belongsTo(Store::class);
    }

    public function menu(){
        return $this->belongsTo(Menu::class);
    }

    public function carts()
     {
         return $this->hasMany(Cart::class);
     }
}
