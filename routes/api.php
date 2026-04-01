<?php

    use App\Http\Controllers\Api\MetadataController;
    use App\Http\Controllers\Api\CoffeeShopController;
    use App\Http\Controllers\Api\StatsController;
    use App\Http\Controllers\Api\CityController;
    use App\Http\Controllers\Api\CoffeeMenuController;
    use App\Http\Controllers\Api\MenuSweetController;
    use Illuminate\Support\Facades\Route;


    Route::get('/metadata/tables', [MetadataController::class, 'tables']);
    Route::get('/metadata/structure/{table}', [MetadataController::class, 'tableStructure']);

    Route::get('/coffee-shops', [CoffeeShopController::class, 'index']);
    Route::get('/coffee-shops/{id}', [CoffeeShopController::class, 'show']);
    Route::get('/coffee-shops/search/filter', [CoffeeShopController::class, 'searchCoffee']);
    Route::post('/coffee-shops', [CoffeeShopController::class, 'store']);

    Route::get('/stats/coffee-shops-by-city', [StatsController::class, 'coffeeShopsByCity']);
    Route::get('/stats/average-price-by-city', [StatsController::class, 'averagePriceByCity']);

    Route::post('/cities', [CityController::class, 'store']);
    Route::post('/coffee-menus', [CoffeeMenuController::class, 'store']);
    Route::post('/sweets', [MenuSweetController::class, 'store']);
?>