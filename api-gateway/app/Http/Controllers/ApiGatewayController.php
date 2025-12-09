<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Shared\Libraries\Security\JWTService;

class ApiGatewayController extends Controller
{
    // Public API structure (client sees these)
    // Example: /api/v1/products/*  => product-service
    protected $routes = [
        '/api/v1/auth/' => 'http://iam-service:8000',
        '/api/v1/'      => 'http://product-service:8000',
    ];

    // Public routes that don't require authentication
    protected $publicRoutes = [
        'GET:/api/v1/categories',
        'GET:/api/v1/products',
        'GET:/api/v1/products/featured',
    ];

    public function handle(Request $request)
    {
        $path = $request->getPathInfo(); // ex: /api/v1/categories
        $method = $request->method();
        $routeKey = "{$method}:{$path}";

        foreach ($this->routes as $prefix => $serviceUrl) {

            if (str_starts_with($path, $prefix)) {

                // -------------------------------------------------------
                // AUTH CHECK (skip for /auth/ and public routes)
                // -------------------------------------------------------
                $isPublicRoute = $prefix === '/api/v1/auth/' 
                    || $this->isPublicRoute($method, $path);
                
                if (!$isPublicRoute) {
                    $this->checkJwt($request);
                }

                // -------------------------------------------------------
                // FORWARD REQUEST
                // -------------------------------------------------------
                try {
                    // Transform path for IAM service: /api/v1/auth/* -> /api/auth/*
                    $forwardPath = $path;
                    if ($prefix === '/api/v1/auth/') {
                        $forwardPath = str_replace('/api/v1/auth', '/api/auth', $path);
                    }

                    $response = Http::withHeaders($this->filterHeaders($request->headers->all()))
                        ->send(
                            $request->method(),
                            rtrim($serviceUrl, '/') . $forwardPath,
                            [
                                'body' => $request->getContent(),
                            ]
                        );

                    return response($response->body(), $response->status())
                        ->withHeaders($this->filterHeaders($response->headers()));

                } catch (\Exception $e) {
                    return response()->json([
                        'error' => 'Service unavailable',
                        'details' => $e->getMessage(),
                    ], 503);
                }
            }
        }

        return response()->json(['message' => 'Not Found'], 404);
    }

    // -------------------------------------------------------
    // CHECK IF ROUTE IS PUBLIC
    // -------------------------------------------------------
    protected function isPublicRoute(string $method, string $path): bool
    {
        // Check exact matches
        if (in_array("{$method}:{$path}", $this->publicRoutes)) {
            return true;
        }

        // Check dynamic routes (e.g., GET:/api/v1/categories/{slug}, GET:/api/v1/products/{slug})
        foreach ($this->publicRoutes as $publicRoute) {
            [$routeMethod, $routePath] = explode(':', $publicRoute, 2);
            
            if ($routeMethod === $method) {
                // Convert route pattern to regex (e.g., /api/v1/categories/{category} -> /api/v1/categories/.+)
                $pattern = preg_replace('/\{[^}]+\}/', '[^/]+', $routePath);
                $regex = '#^' . $pattern . '$#';
                
                if (preg_match($regex, $path)) {
                    return true;
                }
            }
        }

        // Check nested public routes (e.g., /api/v1/products/{product}/reviews, /api/v1/products/{product}/inventory)
        if ($method === 'GET') {
            if (preg_match('#^/api/v1/products/[^/]+/(reviews|inventory)$#', $path)) {
                return true;
            }
            if (preg_match('#^/api/v1/categories/[^/]+$#', $path)) {
                return true;
            }
        }

        return false;
    }

    // -------------------------------------------------------
    // JWT VERIFY
    // -------------------------------------------------------
    protected function checkJwt(Request $request)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $m)) {
            abort(401, 'Unauthorized - Token missing');
        }

        try {
            $decoded = JWTService::decode($m[1], $this->getPublicKeyPath());
            $request->merge(['jwt_user' => $decoded]);
        } catch (\Exception $e) {
            abort(401, 'Unauthorized - Invalid token: ' . $e->getMessage());
        }
    }

    /**
     * Resolve the public key path for JWT verification.
     */
    protected function getPublicKeyPath(): string
    {
        $keyPath = config('app.jwt_public_key', env('JWT_PUBLIC_KEY'));

        if ($keyPath) {
            return str_starts_with($keyPath, 'file://')
                ? substr($keyPath, 7)
                : $keyPath;
        }

        return base_path('storage/jwt-keys/public.pem');
    }

    // -------------------------------------------------------
    // CLEAN SYSTEM HEADERS BEFORE FORWARDING
    // -------------------------------------------------------
    protected function filterHeaders(array $headers)
    {
        $skip = ['host', 'content-length', 'transfer-encoding'];

        return collect($headers)
            ->map(fn($h) => is_array($h) ? $h[0] : $h)
            ->except($skip)
            ->toArray();
    }
}
