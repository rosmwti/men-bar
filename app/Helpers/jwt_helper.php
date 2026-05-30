<?php

use Config\JWT as JWTConfig;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if (!function_exists('generateJWT')) {
    function generateJWT(array $data): string
    {
        $config = new JWTConfig();
        $issuedAt = time();
        $payload = [
            'iat' => $issuedAt,
            'exp' => $issuedAt + $config->expiration,
            'iss' => $config->issuer,
            'data' => $data,
        ];
        return JWT::encode($payload, $config->key, $config->algorithm);
    }
}

if (!function_exists('validateJWT')) {
    function validateJWT(string $token): object
    {
        $config = new JWTConfig();
        return JWT::decode($token, new Key($config->key, $config->algorithm));
    }
}

if (!function_exists('getJWTFromRequest')) {
    function getJWTFromRequest(): ?string
    {
        $authHeader = service('request')->getHeaderLine('Authorization');
        if ($authHeader && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return $matches[1];
        }
        return null;
    }
}
