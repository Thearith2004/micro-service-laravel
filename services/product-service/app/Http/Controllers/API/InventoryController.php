<?php

namespace App\Http\Controllers\API;

use App\Models\Product;
use App\Http\Requests\UpdateInventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class InventoryController extends Controller
{
    /**
     * Display inventory for a product.
     */
    public function show(Product $product): InventoryResource
    {
        return new InventoryResource($product->inventory);
    }

    /**
     * Update inventory for a product.
     */
    public function update(UpdateInventoryRequest $request, Product $product): JsonResponse
    {
        $inventory = $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            $request->validated()
        );

        return response()->json([
            'message' => 'Inventory updated successfully',
            'data' => new InventoryResource($inventory),
        ]);
    }

    /**
     * Reserve inventory.
     */
    public function reserve(Product $product): JsonResponse
    {
        $quantity = request('quantity', 1);
        
        if (!$product->inventory) {
            return response()->json([
                'message' => 'Inventory not found',
            ], 404);
        }

        $success = $product->inventory->reserve($quantity);

        if (!$success) {
            return response()->json([
                'message' => 'Insufficient inventory',
            ], 422);
        }

        return response()->json([
            'message' => 'Inventory reserved successfully',
            'data' => new InventoryResource($product->inventory->fresh()),
        ]);
    }

    /**
     * Release reserved inventory.
     */
    public function release(Product $product): JsonResponse
    {
        $quantity = request('quantity', 1);
        
        if (!$product->inventory) {
            return response()->json([
                'message' => 'Inventory not found',
            ], 404);
        }

        $product->inventory->release($quantity);

        return response()->json([
            'message' => 'Inventory released successfully',
            'data' => new InventoryResource($product->inventory->fresh()),
        ]);
    }
}
