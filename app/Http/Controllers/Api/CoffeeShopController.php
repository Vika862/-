<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoffeeShop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CoffeeShopController extends Controller
{
    public function index(): JsonResponse
    {
        $coffeeShops = CoffeeShop::with(['city', 'coffeeMenus', 'sweets'])->get();
        return response()->json(['data' => $coffeeShops]);
    }

    public function show($id): JsonResponse
    {
        $coffeeShop = CoffeeShop::with(['city', 'coffeeMenus', 'sweets'])
            ->findOrFail($id);

        return response()->json(['data' => $coffeeShop]);
    }

    public function searchCoffee(Request $request): JsonResponse
    {
        $query = CoffeeShop::with(['city', 'coffeeMenus']);

        if ($request->has('name')) {
            $query->where('name_coffee_shop', 'like', '%' . $request->name . '%');
        }

        if ($request->has('city')) {
            $query->whereHas('city', function ($q) use ($request) {
                $q->where('name_city', 'like', '%' . $request->city . '%');
            });
        }

        $coffeeShops = $query->paginate(10);
        return response()->json($coffeeShops);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name_coffee_shop' => 'required|string',
            'address_coffeeshop' => 'required|string',
            'city_coffeeshop_bd' => 'required|exists:city,id_city',
            'phone_coffeeshop' => 'nullable|string',
            'opening_hours_coffeeshop' => 'nullable|string'
        ]);

        $coffeeShop = CoffeeShop::create($request->all());
        return response()->json($coffeeShop, 201);
    }
}