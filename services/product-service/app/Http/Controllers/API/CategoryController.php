<?php

namespace App\Http\Controllers\API;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryResourceCollection;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(): CategoryResourceCollection
    {
        $categories = Category::with(['parent', 'children'])
            ->when(request('active'), fn($q) => $q->active())
            ->when(request('root'), fn($q) => $q->root())
            ->orderBy('sort_order')
            ->paginate(request('per_page', 15));

        return new CategoryResourceCollection($categories);
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => new CategoryResource($category->load(['parent', 'children'])),
            'timestamp' => now()->toISOString(),
        ], 201);
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Category retrieved successfully',
            'data' => new CategoryResource(
                $category->load(['parent', 'children', 'products'])
            ),
            'timestamp' => now()->toISOString(),
        ]);
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data' => new CategoryResource($category->load(['parent', 'children'])),
            'timestamp' => now()->toISOString(),
        ]);
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category): JsonResponse
    {
        if ($category->products()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with products',
                'error' => 'Category has associated products. Please remove or reassign products before deleting.',
                'timestamp' => now()->toISOString(),
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully',
            'data' => null,
            'timestamp' => now()->toISOString(),
        ]);
    }
}
