<?php

require_once 'config.php';
require_once 'vendor/autoload.php'; // For JWT library

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// JWT Algorithm
define('JWT_ALGORITHM', 'HS256');

// Middleware to validate JWT token
function validateToken($requiredRole = null) {
    $headers = getallheaders();
    if (!isset($headers['Authorization'])) {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Authorization header missing"]);
        exit;
    }

    $authHeader = $headers['Authorization'];
    $token = str_replace('Bearer ', '', $authHeader);

    try {
        $decoded = JWT::decode($token, new Key(JWT_SECRET, JWT_ALGORITHM));
        
        // Check role if required
        if ($requiredRole && $decoded->role !== $requiredRole) {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Insufficient permissions"]);
            exit;
        }
        
        return $decoded;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Invalid token"]);
        exit;
    }
}

?>
