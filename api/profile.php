<?php
// Include the database configuration
include('db.php');
include('validation.php');

// Function to handle GET request - Fetch logged-in user's profile
function getProfile($pdo): void {
    // Validate user token and get user ID
    $tokenData = validateToken();
    $userId = $tokenData->id;
    
    // Fetch user data
    $sql = "SELECT id, first_name, last_name, email, role, created_at FROM user WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($profile) {
        echo json_encode(["status" => "success", "data" => $profile]);
    } else {
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    getProfile($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
