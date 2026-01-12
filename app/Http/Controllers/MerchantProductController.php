<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantProductRequest;
use App\Http\Requests\MerchantProductUpdateRequest;
use App\Services\MerchantProductService;
use Illuminate\Http\Request;

class MerchantProductController extends Controller
{
    //
    private MerchantProductService $merchantProductService;

    public function __construct(MerchantProductService $merchantProductService)
    {
        $this->merchantProductService = $merchantProductService;
    }

    public function store(MerchantProductRequest $request, int $merchant)
    {
        $validate = $request->validated();
        $validate['merchant_id'] = $merchant;

        $merchantProduct = $this->merchantProductService->assignProductToMerchant($validate);

        return response()->json([
            'message' => 'Product assigned to merchant successfully',
            'data' => $merchantProduct
        ], 201);
    }

    public function update(MerchantProductUpdateRequest $request, int $merchantId, int $productId)
    {
        $validate = $request->validated();

        $merchantProduct = $this->merchantProductService->updateStock(
            $merchantId,
            $productId,
            $validate['stock'],
            $validate['warehouse_id']
        );

        return response()->json([
            'message' => 'Stock updated successfully',
            'data' => $merchantProduct
        ]);
    }

    public function destroy(int $merchantId, int $product)
    {
        $this->merchantProductService->removeProductFromMerchant($merchantId, $product);

        return response()->json([
            'message' => 'Product removed from merchant successfully'
        ]);
    }
}
