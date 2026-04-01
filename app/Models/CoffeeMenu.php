<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Model;

class CoffeeMenu extends Model
{
    protected $table = 'coffee_menu';
    protected $primaryKey = 'id_coffee';
    public $timestamps = false;
    protected $fillable = [
        'name_coffee',
        'description_coffee',
        'address_coffee_bd',
        'price_coffee'
    ];
    public function addressCoffeeBd()
    {
        return $this->belongsTo(CoffeeShop::class, 'address_coffee_bd', 'id_coffee_shop');

    }
}