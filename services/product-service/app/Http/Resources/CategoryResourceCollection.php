<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class CategoryResourceCollection extends BaseResourceCollection
{
    /**
     * Get the message for the response.
     */
    protected function getMessage(): string
    {
        return "Categories retrieved successfully.";
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        $additional = array_merge(parent::with($request), [
            'filters' => [
                'active' => $request->boolean('active'),
                'root' => $request->boolean('root'),
                'per_page' => $request->integer('per_page', 15),
            ],
        ]);

        // Remove duplicate pagination data that Laravel adds
        return $additional;
    }

    /**
     * Customize the response for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Http\JsonResponse  $response
     * @return void
     */
    public function withResponse(Request $request, $response): void
    {
        parent::withResponse($request, $response);
        
        // Clean up duplicate pagination data
        $data = json_decode($response->getContent(), true);
        
        if (isset($data['meta']) && is_array($data['meta'])) {
            $meta = $data['meta'];
            
            // Clean links - remove numeric keys and keep only essential links
            $links = $meta['links'] ?? [];
            $cleanLinks = [];
            foreach (['first', 'last', 'prev', 'next'] as $key) {
                if (isset($links[$key])) {
                    $cleanLinks[$key] = $links[$key];
                }
            }
            
            // Build clean meta object
            $cleanMeta = [
                'pagination' => $meta['pagination'] ?? [],
                'links' => $cleanLinks,
            ];
            
            // Move filters from root to meta if they exist
            if (isset($data['filters'])) {
                $cleanMeta['filters'] = $data['filters'];
                unset($data['filters']);
            }
            
            // Remove duplicate pagination fields from meta root
            foreach (['current_page', 'from', 'last_page', 'path', 'per_page', 'to', 'total'] as $key) {
                unset($meta[$key]);
            }
            
            $data['meta'] = $cleanMeta;
            $response->setContent(json_encode($data));
        }
    }
}

