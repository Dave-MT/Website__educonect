<?php
// Include required files
include('db.php');
include('validation.php');

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// Function to handle GET request (Read operation)
function getdiscussions($pdo): void {
    $sql = "SELECT d.*, 
                   u.first_name, u.last_name, u.role, u.email, u.id as user_id,
                   c.class_name
            FROM discussion d
            JOIN user u ON d.user_id = u.id
            JOIN class c ON d.class_id = c.id
            ORDER BY d.created_at ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $classes]);
}

// Function to get discussions by class_id from URI segment
function getClassDiscussions($pdo): void {
    // Get class_id from URI segment
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri_segments = explode('/', $uri);
    
    // Validate class_id
    if (count($uri_segments) < 1 || !is_numeric(end($uri_segments))) {
        echo json_encode(["status" => "error", "message" => "Invalid class ID"]);
        return;
    }
    
    $class_id = (int)end($uri_segments);
    
    $sql = "SELECT d.*, 
                   u.first_name, u.last_name, u.role, u.email, u.id as user_id,
                   c.class_name
            FROM discussion d
            JOIN user u ON d.user_id = u.id
            JOIN class c ON d.class_id = c.id
            WHERE d.class_id = :class_id
            ORDER BY d.created_at ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':class_id', $class_id, PDO::PARAM_INT);
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $classes]);
}

// Function to handle POST request (Create operation)
function creatediscussion($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Ensure the required fields are provided and valid
    if (!isset($data['class_id']) || !isset($data['user_id']) || !isset($data['message'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }
    
    // Validate class_id is a positive integer
    if (!filter_var($data['class_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        echo json_encode(["status" => "error", "message" => "Invalid class ID"]);
        return;
    }
    
    // Validate user_id is a positive integer
    if (!filter_var($data['user_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        echo json_encode(["status" => "error", "message" => "Invalid user ID"]);
        return;
    }

    // Map request 'message' to database 'messege'
    $sql = "INSERT INTO discussion (class_id, user_id, message) VALUES (:class_id, :user_id, :message)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':class_id', $data['class_id']);
    $stmt->bindParam(':user_id', $data['user_id']);
    $stmt->bindParam(':message', $data['message']);
    
    
    if ($stmt->execute()) {
        $insertedId = $pdo->lastInsertId();
        $stmt = $pdo->prepare("SELECT *, message  FROM discussion WHERE id = :id");
        $stmt->bindParam(':id', $insertedId);
        $stmt->execute();
        $createdDiscussion = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "status" => "success", 
            "message" => "Discussion created",
            "data" => $createdDiscussion
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create discussion"]);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "discussion created"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create discussion"]);
    }
}

// Function to handle PUT request (Update operation)
function updatediscussion($pdo, $userId) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['message'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    $sql = "UPDATE discussion SET message = :message WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':message', $data['message']);
    $stmt->bindParam(':user_id', $userId);

    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "discussion updated"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Discussion not found or you don't have permission to update it"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update discussion"]);
    }
}

// Function to handle DELETE request (Delete operation)
function deletediscussion($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing class ID"]);
        return;
    }

    $sql = "DELETE FROM discussion WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "discussion deleted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete discussion"]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if URI contains a numeric class_id
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri_segments = explode('/', $uri);
    
    if (count($uri_segments) > 0 && is_numeric(end($uri_segments))) {
        getClassDiscussions($pdo);
    } else {
        getdiscussions($pdo);
    }
} else {
    // Validate token for POST/PUT/DELETE
    $decodedToken = validateToken();
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        creatediscussion($pdo);
    } elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
        updatediscussion($pdo, $decodedToken->id);
    } elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
        deletediscussion($pdo);
    } else {
        // Return 405 Method Not Allowed if the HTTP method is not supported
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
    }
}
