<?php
// Include required files
include('db.php');
include('validation.php');

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// Function to get all resources
function getresources($pdo): void {
    $sql = "SELECT r.id, r.title, r.file_url, r.class_id, r.uploaded_by, r.created_at, r.updated_at,
                   u.first_name, u.last_name, u.role, u.email, u.id as user_id,
                   c.class_name
            FROM resource r
            JOIN user u ON r.uploaded_by = u.id
            JOIN class c ON r.class_id = c.id
            ORDER BY r.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $resources]);
}

// Function to get a single resource by ID
function getresource($pdo, $id): void {
    $sql = "SELECT r.id, r.title, r.file_url, r.class_id, r.uploaded_by, r.created_at, r.updated_at,
                   u.first_name, u.last_name, u.role, u.email, u.id as user_id,
                   c.class_name
            FROM resource r
            JOIN user u ON r.uploaded_by = u.id
            JOIN class c ON r.class_id = c.id
            WHERE r.id = :id
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $resource = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resource) {
        echo json_encode(["status" => "success", "data" => $resource]);
    } else {
        echo json_encode(["status" => "error", "message" => "Resource not found"]);
    }
}

// Function to handle POST request (Create operation)
function createresource($pdo, $userId) {
    // Handle both JSON and FormData inputs
    if (!empty($_FILES)) {
        // FormData submission
        $data = $_POST;
        $file = $_FILES['file'];
    } else {
        // JSON submission
        $data = json_decode(file_get_contents('php://input'), true);
        if (isset($data['file_url']) && !isset($data['file_name'])) {
            echo json_encode(["status" => "error", "message" => "File name is required when uploading a file"]);
            return;
        }
    }
    
    // Ensure the required fields are provided
    if (!isset($data['title']) || !isset($data['class_id'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    // Handle file upload for FormData
    if (!empty($_FILES)) {
        if (!isset($_FILES['file'])) {
            echo json_encode(["status" => "error", "message" => "No file uploaded"]);
            return;
        }

        $file = $_FILES['file'];
        
        // Validate file upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(["status" => "error", "message" => "File upload error"]);
            return;
        }

        // // Generate unique file name
        // $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        // $fileName = 'resource_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        // $filePath = 'uploads/' . $fileName;

        // Generate unique file name
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'resource_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

        // Use absolute path for the uploads directory
        $uploadDir = __DIR__ . '/../uploads/';  // Adjust this depending on your script location

        // Make sure $uploadDir ends with a slash
        if (substr($uploadDir, -1) !== DIRECTORY_SEPARATOR) {
            $uploadDir .= DIRECTORY_SEPARATOR;
        }

        $filePath = $uploadDir . $fileName;


        
        // Move uploaded file to destination
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            echo json_encode(["status" => "error", "message" => "Failed to save file"]);
            return;
        }

        $sql = "INSERT INTO resource (title, file_url, class_id, uploaded_by) VALUES (:title, :file_url, :class_id, :uploaded_by)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':file_url', $filePath);
        $stmt->bindParam(':class_id', $data['class_id']);
        $stmt->bindParam(':uploaded_by', $userId);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "resource created"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to create resource"]);
        }
    }
}

// Simplified updateresource function
function updateresource($pdo, $userId) {
    // Get input data
    $data = $_SERVER['REQUEST_METHOD'] === 'PUT' 
        ? json_decode(file_get_contents('php://input'), true)
        : $_POST;

    // Validate required fields
    if (!isset($data['id']) || !isset($data['title']) || !isset($data['class_id'])) {
        echo json_encode([
            "status" => "error", 
            "message" => "Missing required fields"
        ]);
        return;
    }

    // Handle file upload if present (for FormData requests)
    if (!empty($_FILES['file'])) {
        $file = $_FILES['file'];
        
        // Validate file upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(["status" => "error", "message" => "File upload error"]);
            return;
        }

        // Generate unique file name
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'resource_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $filePath = 'uploads/' . $fileName;
        
        // Move uploaded file to destination
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            echo json_encode(["status" => "error", "message" => "Failed to save file"]);
            return;
        }
        
        // Add file path to update data
        $data['file_url'] = $filePath;
    }

    // Get existing file_url if no new file is provided
    $existingFile = null;
    if (!isset($data['file_url'])) {
        $stmt = $pdo->prepare("SELECT file_url FROM resource WHERE id = :id");
        $stmt->execute([':id' => $data['id']]);
        $existingFile = $stmt->fetchColumn();
    }

    // Update resource
    $sql = "UPDATE resource SET 
            title = :title, 
            file_url = :file_url, 
            class_id = :class_id 
            WHERE id = :id AND uploaded_by = :uploaded_by";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $data['title'],
        ':file_url' => $data['file_url'] ?? $existingFile,
        ':class_id' => $data['class_id'],
        ':id' => $data['id'],
        ':uploaded_by' => $userId
    ]);

    echo json_encode(["status" => "success", "message" => "Resource updated"]);
}

// Function to handle DELETE request (Delete operation)
function deleteresource($pdo, $userId) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing resource ID"]);
        return;
    }

    $sql = "DELETE FROM resource WHERE id = :id AND uploaded_by = :uploaded_by";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $data['id'], ':uploaded_by' => $userId]);

    echo json_encode(["status" => "success", "message" => "resource deleted"]);
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['id'])) {
        getresource($pdo, $_GET['id']);
    } else {
        getresources($pdo);
    }
} else {
    // Validate token and check for teacher role
    $decodedToken = validateToken('teacher');
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        createresource($pdo, $decodedToken->id);
    } elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
        updateresource($pdo, $decodedToken->id);
    } elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
        deleteresource($pdo, $decodedToken->id);
    } else {
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
    }
}
