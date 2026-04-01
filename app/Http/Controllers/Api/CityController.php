<?php

namespace App\Http\Controllers\Api;

use App\Models\City;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name_city' => 'required|string|unique:city,name_city'
        ]);

        $city = City::create([
            'name_city' => $request->name_city
        ]);

        return response()->json($city, 201);
    }
}