<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'city';
    protected $primaryKey = 'id_city';
    public $timestamps = false;
    protected $fillable = ['name_city'];
    public function coffeeShops()
    {
        return $this->hasMany(CoffeeShop::class, 'city_coffeeshop_bd', 'id_city');

    }
}

