<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuSweet extends Model
{
    protected $table = 'menu_sweet';
    protected $primaryKey = 'id_sweet';
    public $timestamps = false;
    protected $fillable = [
        'name_sweet',
        'description_sweet',
        'coffeeshop_sweet_bd',
        'price_sweet'
    ];
    public function coffeeshopSweetBd()
    {
        return $this->belongsTo(CoffeeShop::class, 'coffeeshop_sweet_bd', 'id_coffee_shop');
    }
}