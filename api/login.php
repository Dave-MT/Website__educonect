<?php
// Include the database configuration
include('db.php');
include('validation.php');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
// Login function
function login($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['email']) || !isset($data['password'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Email and password required"]);
        return;
    }

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = :email");
    $stmt->bindParam(':email', $data['email']);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($data['password'], $user['password'])) {
        $payload = [
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'iat' => time(),
            'exp' => time() + 3600 // Token valid for 1 hour
        ];

        $jwt = JWT::encode($payload, JWT_SECRET, JWT_ALGORITHM);
        echo json_encode([
          "status" => "success", 
          "token" => $jwt,
          "role" => $user['role']
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Invalid credentials"]);
    }
}



// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    login($pdo);

} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
