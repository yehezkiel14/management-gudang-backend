<?php

namespace App\Repositories;

use App\Models\WarehouseProduct;
use Illuminate\Validation\ValidationException;

class WarehouseProductRepository
{
    //

    // Get WarehouseProduct by warehouse_id and product_id
    public function getByWarehouseAndProduct(int $warehouseId, int $productId): ?WarehouseProduct // typehint untuk mengembalikan null jika tidak ditemukan, boleh dipakai atau tidak
    {
        return WarehouseProduct::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->first();
    }


    // Update stock for a specific product in a specific warehouse
    public function updateStock(int $warehouseId, int $productId, int $stock): WarehouseProduct
    {
        $warehouseProduct = $this->getByWarehouseAndProduct($warehouseId, $productId);

        if (!$warehouseProduct) {
            throw ValidationException::withMessages(['product_id' => 'product not found for this warehouse.']);
        }

        $warehouseProduct->update(['stock' => $stock]);
        return $warehouseProduct;
    }
}