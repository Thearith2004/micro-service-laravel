<?php

namespace App\Http\Controllers\API;

use App\Models\Product;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    /**
     * Display reviews for a product.
     */
    public function index(Product $product): AnonymousResourceCollection
    {
        $reviews = $product->reviews()
            ->when(request('approved'), fn($q) => $q->approved())
            ->when(request('verified'), fn($q) => $q->verified())
            ->when(request('rating'), fn($q, $rating) => $q->where('rating', $rating))
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 15));

        return ReviewResource::collection($reviews);
    }

    /**
     * Store a newly created review.
     */
    public function store(StoreReviewRequest $request, Product $product): JsonResponse
    {
        $review = $product->reviews()->create([
            ...$request->validated(),
            'user_id' => auth()->id() ?? $request->input('user_id'),
        ]);

        return response()->json([
            'message' => 'Review submitted successfully',
            'data' => new ReviewResource($review),
        ], 201);
    }

    /**
     * Update the specified review.
     */
    public function update(UpdateReviewRequest $request, Product $product, Review $review): JsonResponse
    {
        // Ensure review belongs to product
        if ($review->product_id !== $product->id) {
            return response()->json([
                'message' => 'Review not found for this product',
            ], 404);
        }

        $review->update($request->validated());

        return response()->json([
            'message' => 'Review updated successfully',
            'data' => new ReviewResource($review),
        ]);
    }

    /**
     * Remove the specified review.
     */
    public function destroy(Product $product, Review $review): JsonResponse
    {
        // Ensure review belongs to product
        if ($review->product_id !== $product->id) {
            return response()->json([
                'message' => 'Review not found for this product',
            ], 404);
        }

        $review->delete();

        return response()->json([
            'message' => 'Review deleted successfully',
        ]);
    }

    /**
     * Approve a review.
     */
    public function approve(Product $product, Review $review): JsonResponse
    {
        if ($review->product_id !== $product->id) {
            return response()->json([
                'message' => 'Review not found for this product',
            ], 404);
        }

        $review->update(['is_approved' => true]);

        return response()->json([
            'message' => 'Review approved successfully',
            'data' => new ReviewResource($review),
        ]);
    }
}
