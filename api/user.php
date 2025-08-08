<?php
// Include the database configuration
include('db.php');
include('validation.php');

// Function to get user's class
function get_user_class($pdo, int $userId): array {
    $sql = "SELECT class FROM user WHERE id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$result || !isset($result['class'])) {
        return ['status' => 'error', 'message' => 'Class not found'];
    }
    
    return ['status' => 'success', 'class' => $result['class']];
}

// Function to get single user by ID - Admin only
function getuser($pdo, int $userId): void {
    validateToken('administrator');
    $sql = "SELECT u.*, c.id AS class_id 
            FROM user u
            LEFT JOIN class c ON u.class = c.id
            WHERE u.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $userId);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(["status" => "error", "message" => "User not found"]);
        return;
    }

    echo json_encode(["status" => "success", "data" => $user]);
}

// Function to handle GET request (Read operation) - Admin only
function getusers($pdo): void {
    validateToken('administrator');
    $sql = "SELECT * FROM user ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $classes]);
}

// Function to handle POST request (Create operation) - Admin only
function createuser($pdo) {
    validateToken('administrator');
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Ensure the required fields are provided
    if (!isset($data['first_name']) || !isset($data['last_name']) || !isset($data['role']) || !isset($data['email'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    // Include class in SQL if role is student
    $sql = "INSERT INTO user (first_name, last_name, role, email, password";
    $values = "VALUES (:first_name, :last_name, :role, :email, :password";
    
    if ($data['role'] === 'student' && isset($data['class'])) {
        $sql .= ", class";
        $values .= ", :class";
    }
    
    $sql .= ") " . $values . ")";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':first_name', $data['first_name']);
    $stmt->bindParam(':last_name', $data['last_name']);
    $stmt->bindParam(':role', $data['role']);
    $stmt->bindParam(':email', $data['email']);
    // Hash password before storing
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt->bindParam(':password', $hashedPassword);
    
    if ($data['role'] === 'student' && isset($data['class'])) {
        $stmt->bindParam(':class', $data['class']);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "user created"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create user"]);
    }
}

// Function to handle PUT request (Update operation) - Admin only
function updateuser($pdo) {
    validateToken('administrator');
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Log incoming request data
    error_log("Update User Request Data: " . print_r($data, true));
    
    // Validate required fields
    $missingFields = [];
    if (!isset($data['first_name'])) $missingFields[] = 'first_name';
    if (!isset($data['last_name'])) $missingFields[] = 'last_name';
    if (!isset($data['role'])) $missingFields[] = 'role';
    if (!isset($data['email'])) $missingFields[] = 'email';
    
    if (!empty($missingFields)) {
        $errorMessage = "Missing required fields: " . implode(', ', $missingFields);
        error_log($errorMessage);
        echo json_encode(["status" => "error", "message" => $errorMessage]);
        return;
    }

    // Build SQL query with optional class field for students
    $sql = "UPDATE user SET first_name = :first_name, last_name = :last_name, role = :role, email = :email";
    
    // Only update password if provided
    if (isset($data['password']) && !empty($data['password'])) {
        $sql .= ", password = :password";
    }
    
    if ($data['role'] === 'student' && isset($data['class'])) {
        $sql .= ", class = :class";
    }
    
    $sql .= " WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':first_name', $data['first_name']);
    $stmt->bindParam(':last_name', $data['last_name']);
    $stmt->bindParam(':role', $data['role']);
    $stmt->bindParam(':email', $data['email']);
    // Hash and bind password only if provided
    if (isset($data['password']) && !empty($data['password'])) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $hashedPassword);
    }
    
    if ($data['role'] === 'student' && isset($data['class'])) {
        $stmt->bindParam(':class', $data['class']);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Class updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update class"]);
    }
}

// Function to handle DELETE request (Delete operation) - Admin only
function deleteuser($pdo) {
    validateToken('administrator');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing user ID"]);
        return;
    }

    $sql = "DELETE FROM user WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "user deleted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete user"]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
if (isset($_GET['id'])) {
    $userId = (int)$_GET['id'];
    getuser($pdo, $userId);
} elseif (isset($_GET['get_class_user_id'])) {
    $userId = (int)$_GET['get_class_user_id'];
    $result = get_user_class($pdo, $userId);
    echo json_encode($result);
} else {
    getusers($pdo);
}
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    createuser($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    updateuser($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    deleteuser($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
