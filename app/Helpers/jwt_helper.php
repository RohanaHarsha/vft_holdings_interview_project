<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

define('JWT_SECRET', '1234_rohana_social_media_platform_1234');

function create_jwt($user)
{
    $payload = [
        'iss'  => 'localhost',
        'iat'  => time(),
        'exp'  => time() + 3600,  
        'id'   => $user['id'],
        'name' => $user['name'],
        'role' => $user['role'],
    ];
    return JWT::encode($payload, JWT_SECRET, 'HS256');
}

function decode_jwt($token)
{
    try {
        return (array) JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
    } catch (\Exception $e) {
        return null;
    }
}

function get_token_from_header()
{
    $headers = apache_request_headers();
    $auth    = $headers['Authorization'] ?? '';
    if (preg_match('/Bearer\s(\S+)/', $auth, $matches)) {
        return $matches[1];
    }
    return null;
}