<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\JwtHelper;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Exception;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');
        if (!$authHeader) {
            return response()->json([
                'status'  => false,
                'message' => 'Token Authorization tidak ditemukan',
            ], 401);
        }

        $token = null;
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
        }

        if (!$token) {
            return response()->json([
                'status'  => false,
                'message' => 'Token Bearer tidak valid',
            ], 401);
        }

        try {
            $decoded = JwtHelper::decode($token);
            // Attach user details to the request attributes
            $request->attributes->add(['jwt_user_id' => $decoded['sub']]);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Token tidak valid atau kedaluwarsa',
                'error'   => $e->getMessage()
            ], 401);
        }

        return $next($request);
    }
}
