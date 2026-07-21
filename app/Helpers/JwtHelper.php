<?php

namespace App\Helpers;

use Exception;
use Log;

class JwtHelper
{
    private static function getSecret(): string
    {
        return env('JWT_SECRET', 'your-very-secure-jwt-secret-key-1234567890-change-me');
    }

    /**
     * Encode payload into a JWT
     */
    public static function encode(array $payload, ?int $expirySeconds = null): string
    {
        $expirySeconds = $expirySeconds ?? (int) env('JWT_TTL', 86400);
        $issuedAt = time();
        $expire = $issuedAt + $expirySeconds;

        $payload['iat'] = $issuedAt;
        $payload['exp'] = $expire;

        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::getSecret(), true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    /**
     * Decode and verify a JWT. Returns the payload array if valid, or throws Exception.
     */
    public static function decode(string $jwt): array
    {
        $tokenParts = explode('.', $jwt);
        if (count($tokenParts) !== 3) {
            throw new Exception('Invalid token structure');
        }

        $header = json_decode(self::base64UrlDecode($tokenParts[0]), true);
        $payload = json_decode(self::base64UrlDecode($tokenParts[1]), true);
        $signature = $tokenParts[2];

        // verify signature
        $validSignature = self::base64UrlEncode(hash_hmac('sha256', $tokenParts[0] . "." . $tokenParts[1], self::getSecret(), true));
        if ($signature !== $validSignature) {
            throw new Exception('Invalid token signature');
        }

        // verify expiration
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            throw new Exception('Token has expired');
        }

        return $payload;
    }

    private static function base64UrlEncode(string $data): string
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    private static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(str_replace(['-', '_'], ['+', '/'], $data));
    }
}
