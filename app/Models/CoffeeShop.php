<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Model;

class CoffeeShop extends Model
{
    protected $table = 'coffee_shop';
    protected $primaryKey = 'id_coffee_shop';
    public $timestamps = false;
    protected $fillable = [
        'address_coffeeshop',
        'city_coffeeshop_bd',
        'phone_coffeeshop',
        'opening_hours_coffeeshop',
        'name_coffee_shop'
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_coffeeshop_bd', 'id_city');
    }

    public function coffeeMenus()
    {
        return $this->hasMany(CoffeeMenu::class, 'address_coffee_bd', 'id_coffee_shop');
    }

    public function sweets()
    {
        return $this->hasMany(MenuSweet::class, 'coffeeshop_sweet_bd', 'id_coffee_shop');
    }


}