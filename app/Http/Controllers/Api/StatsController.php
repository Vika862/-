<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function coffeeShopsByCity(): JsonResponse
    {
        $stats = DB::table('coffee_shop as cs')
            ->join('city as c', 'cs.city_coffeeshop_bd', '=', 'c.id_city')
            ->select('c.name_city as city', DB::raw('COUNT(cs.id_coffee_shop) as coffee_shop_count'))
            ->groupBy('c.name_city')
            ->orderByDesc('coffee_shop_count')
            ->get();

        return response()->json(['data' => $stats]);
    }

    public function averagePriceByCity(): JsonResponse
    {
        $stats = DB::table('coffee_menu as cm')
            ->join('coffee_shop as cs', 'cm.address_coffee_bd', '=', 'cs.id_coffee_shop')
            ->join('city as c', 'cs.city_coffeeshop_bd', '=', 'c.id_city')
            ->select('c.name_city as city', DB::raw('AVG(cm.price_coffee) as avg_price'))
            ->groupBy('c.name_city')
            ->orderByDesc('avg_price')
            ->get();

        return response()->json(['data' => $stats]);
    }
}