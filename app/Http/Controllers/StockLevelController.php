<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockLevel;

class StockLevelController extends Controller
{
    public function getStockLevel(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'store_id' => 'required|exists:stores,id',
            'date' => 'required|date',
        ]);

        $stockLevel = StockLevel::where('product_id', $request->product_id)
            ->where('store_id', $request->store_id)
            ->where('recorded_at', '<=', $request->date)
            ->orderBy('recorded_at', 'desc')
            ->first();

        return response()->json([
            'stockLevel' => $stockLevel ? $stockLevel->stock : 'No record found'
        ]);
    }
}
