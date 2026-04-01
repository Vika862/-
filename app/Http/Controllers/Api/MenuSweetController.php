<?php

namespace App\Http\Controllers\Api;

use App\Models\MenuSweet;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MenuSweetController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name_sweet' => 'required|string',
            'description_sweet' => 'nullable|string',
            'coffeeshop_sweet_bd' => 'required|exists:coffee_shop,id_coffee_shop',
            'price_sweet' => 'required|numeric'
        ]);

        $sweet = MenuSweet::create($request->all());
        return response()->json($sweet, 201);
    }
}