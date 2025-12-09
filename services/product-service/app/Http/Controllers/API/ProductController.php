<?php

namespace App\Http\Controllers\API;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(): AnonymousResourceCollection
    {
        $products = Product::with(['category', 'primaryImage', 'inventory'])
            ->when(request('category'), fn($q, $category) => 
                $q->whereHas('category', fn($query) => $query->where('slug', $category))
            )
            ->when(request('active'), fn($q) => $q->active())
            ->when(request('featured'), fn($q) => $q->featured())
            ->when(request('in_stock'), fn($q) => $q->inStock())
            ->when(request('search'), fn($q, $search) => 
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
            )
            ->when(request('min_price'), fn($q, $price) => $q->where('price', '>=', $price))
            ->when(request('max_price'), fn($q, $price) => $q->where('price', '<=', $price))
            ->when(request('sort'), function($q, $sort) {
                return match($sort) {
                    'price_asc' => $q->orderBy('price', 'asc'),
                    'price_desc' => $q->orderBy('price', 'desc'),
                    'name' => $q->orderBy('name', 'asc'),
                    'newest' => $q->orderBy('created_at', 'desc'),
                    default => $q->orderBy('created_at', 'desc'),
                };
            }, fn($q) => $q->orderBy('created_at', 'desc'))
            ->paginate(request('per_page', 15));

        return ProductResource::collection($products);
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        // Create inventory record
        if ($request->has('inventory')) {
            $product->inventory()->create($request->input('inventory'));
        }

        // Create images
        if ($request->has('images')) {
            foreach ($request->input('images') as $index => $image) {
                $product->images()->create([
                    ...$image,
                    'sort_order' => $index,
                ]);
            }
        }

        return response()->json([
            'message' => 'Product created successfully',
            'data' => new ProductResource($product->load(['category', 'images', 'inventory'])),
        ], 201);
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource(
            $product->load(['category', 'images', 'inventory', 'reviews'])
        );
    }

    /**
     * Update the specified product.
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        // Update inventory if provided
        if ($request->has('inventory')) {
            $product->inventory()->updateOrCreate(
                ['product_id' => $product->id],
                $request->input('inventory')
            );
        }

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product->load(['category', 'images', 'inventory'])),
        ]);
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }

    /**
     * Get featured products.
     */
    public function featured(): AnonymousResourceCollection
    {
        $products = Product::with(['category', 'primaryImage', 'inventory'])
            ->featured()
            ->active()
            ->limit(request('limit', 8))
            ->get();

        return ProductResource::collection($products);
    }
}
