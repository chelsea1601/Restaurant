<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = ['menu_name', 'menu_description', 'poster', 'menu_type',
    'actived'];

    public function order(){
        return $this->hasMany(Order::class);
    }
}
