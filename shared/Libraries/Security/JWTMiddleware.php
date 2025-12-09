<?php

namespace Shared\Libraries\Security;


use Closure;
use Exception;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;


class JWTMiddleware
{
    public function handle($request, Closure $next)
    {
        $authHeader = $request->header('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return response()->json(['error' => 'Token not provided'], 401);
        }


        $token = $matches[1];
        try {
            $decoded = JWTService::decode($token, env('JWT_PUBLIC_KEY'));
            // inject user data into request
            $request->attributes->set('jwt', $decoded);
        } catch (ExpiredException $e) {
            return response()->json(['error' => 'Token expired'], 401);
        } catch (SignatureInvalidException $e) {
            return response()->json(['error' => 'Invalid signature'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Invalid token', 'msg' => $e->getMessage()], 401);
        }


        return $next($request);
    }
}
