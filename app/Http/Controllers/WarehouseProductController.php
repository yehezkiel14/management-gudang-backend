<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseProductUpdateRequest;
use App\Services\WarehouseService;
use Illuminate\Http\Request;

class WarehouseProductController extends Controller
{
    //
    private WarehouseService $warehouseService;

    public function __construct(WarehouseService $warehouseService)
    {
        $this->warehouseService = $warehouseService;
    }

    // Attach a product to a warehouse with stock information
    public function attach(Request $request, int $warehouseId)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock' => 'required|integer|min:1',
        ]);

        $this->warehouseService->attachProduct(
            $warehouseId,
            $request->input('product_id'),
            $request->input('stock')
        );

        return response()->json(['message' => 'Product attached to warehouse successfully'], 200);
    }

    // Detach a product from a warehouse
    public function detach(int $warehouseId, int $productId)
    {
        

            $this->warehouseService->detachProduct(
                $warehouseId,
                $productId
            ); 
        return response()->json(['message' => 'Product detached from warehouse successfully'], 200);
    }

    public function update(WarehouseProductUpdateRequest $request, int $warehouseId, int $productId)
    {
        $warehouseProduct = $this->warehouseService->updateProductStock(
            $warehouseId,
            $productId,
            $request->validated()['stock']
        );

        return response()->json([
            'message' => 'Stock updated successfully',
            'data' => $warehouseProduct
        ], 200);
    }
}
