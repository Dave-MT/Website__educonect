<?php
// Include the database configuration
include('db.php');

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// Function to get all classes
function getclasses($pdo): void {
    $sql = "SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) AS teacher_name 
            FROM class c
            LEFT JOIN user u ON c.teacher_id = u.id
            ORDER BY c.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $classes]);
}

// Function to get a single class by ID
function getClassById($pdo, $id): void {
    $sql = "SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) AS teacher_name 
            FROM class c
            LEFT JOIN user u ON c.teacher_id = u.id
            WHERE c.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $class = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($class) {
        echo json_encode(["status" => "success", "data" => $class]);
    } else {
        echo json_encode(["status" => "error", "message" => "Class not found"]);
    }
}

// Function to handle POST request (Create operation)
function createClass($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Ensure the required fields are provided
    if (!isset($data['class_name']) || !isset($data['teacher_id'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    $sql = "INSERT INTO class (class_name, teacher_id) VALUES (:class_name, :teacher_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':class_name', $data['class_name']);
    $stmt->bindParam(':teacher_id', $data['teacher_id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "class created"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create class"]);
    }
}

// Function to handle PUT request (Update operation)
function updateClass($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['class_name']) || !isset($data['teacher_id'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    $sql = "UPDATE class SET class_name = :class_name, teacher_id = :teacher_id WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':class_name', $data['class_name']);
    $stmt->bindParam(':teacher_id', $data['teacher_id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Class updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update class"]);
    }
}

// Function to handle DELETE request (Delete operation)
function deleteClass($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing class ID"]);
        return;
    }

    $sql = "DELETE FROM class WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Class deleted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete Class"]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['id'])) {
        getClassById($pdo, $_GET['id']);
    } else {
        getclasses($pdo);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    createClass($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    updateClass($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    deleteClass($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
