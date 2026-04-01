<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class MetadataController extends Controller
{
    public function tables(): JsonResponse
    {
        $tables = ['city', 'coffee_shop', 'coffee_menu', 'menu_sweet'];
        $result = [];

        foreach ($tables as $table) {
            $result[] = [
                'table_name' => $table,
                'row_count' => DB::table($table)->count(),
            ];
        }

        return response()->json(['data' => $result]);
    }

    public function tableStructure($table): JsonResponse
    {
        $aTables = ['city', 'coffee_shop', 'coffee_menu', 'menu_sweet'];
        if (!in_array($table, $aTables)) {
            return response()->json(['error' => 'Таблиц не найдено'], 404);
        }

        $columns = DB::select("DESCRIBE `{$table}`");
        $result = [];

        foreach ($columns as $column) {
            $result[] = [
                'column_name' => $column->Field,
                'type' => $column->Type,
                'nullable' => $column->Null === 'YES',
                'default' => $column->Default,
                'key' => $column->Key
            ];
        }

        return response()->json(['data' => $result]);
    }
}