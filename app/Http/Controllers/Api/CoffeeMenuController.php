<?php

namespace App\Http\Controllers\Api;

use App\Models\CoffeeMenu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CoffeeMenuController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name_coffee' => 'required|string',
            'description_coffee' => 'nullable|string',
            'address_coffee_bd' => 'required|exists:coffee_shop,id_coffee_shop',
            'price_coffee' => 'required|numeric'
        ]);

        $coffeeMenu = CoffeeMenu::create([
            'name_coffee' => $request->name_coffee,
            'description_coffee' => $request->description_coffee,
            'address_coffee_bd' => $request->address_coffee_bd,
            'price_coffee' => $request->price_coffee
        ]);

        return response()->json($coffeeMenu, 201);
    }
}