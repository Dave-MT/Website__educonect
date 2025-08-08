<?php
// Include the database configuration and validation
include('db.php');
include('validation.php');


// Set Content-Type to JSON for API responses
header('Content-Type: application/json');



function get_user_class_ids($pdo, int $userId): array {
    $sql = "SELECT class FROM user WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $userId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
}

// Function to handle GET request (Read operation)
function getassignments($pdo): void {
    // validateToken();
    $sql = "SELECT a.id, a.title, a.description, a.teacher_id, c.class_name as class_name, a.deadline, a.file, a.created_at, a.updated_at 
            FROM assignment a
            JOIN class c ON a.class_id = c.id
            ORDER BY a.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $assignment = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $assignment]);
}

function getassignments_student ($pdo, int $userId): void {
    validateToken('student');
    
    // Get user's class_ids
    $classIds = get_user_class_ids($pdo, $userId);
    if (empty($classIds)) {
        echo json_encode(["status" => "success", "data" => []]);
        return;
    }

    // Get assignments with submission status for user's classes
            // Create parameter placeholders for class IDs
            $classParams = [];
            foreach ($classIds as $index => $classId) {
                $classParams[":class_id_$index"] = $classId;
            }

            $sql = "SELECT a.id, a.title, a.description, a.teacher_id, a.class_id, a.deadline, a.file, a.created_at, a.updated_at,
            CASE WHEN s.id IS NOT NULL THEN 'submitted' ELSE 'not submitted' END AS status
            FROM assignment a
            LEFT JOIN assignment_submission s ON a.id = s.assignment_id AND s.user_id = :user_id
            WHERE a.class_id IN (".implode(',', array_keys($classParams)).")
            ORDER BY a.created_at DESC";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':user_id', $userId);
            foreach ($classParams as $param => $value) {
                $stmt->bindValue($param, $value);
            }
            $stmt->execute();
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $assignments]);
}

// Function to handle POST request (Create operation)
function createassignment($pdo): void {
    validateToken('teacher');
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Ensure the required fields are provided
    if (!isset($data['title']) || !isset($data['description']) || !isset($data['teacher_id']) || !isset($data['class_id']) || !isset($data['deadline']) || !isset($data['file'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    // Create uploads directory if it doesn't exist
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Handle base64 file upload
    $fileData = base64_decode($data['file']);
    // Get file type from base64 data
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->buffer($fileData);
    
    // Map common MIME types to extensions
    $mimeToExt = [
        'application/pdf' => '.pdf',
        'application/msword' => '.doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => '.docx',
        'application/vnd.ms-excel' => '.xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => '.xlsx',
        'application/vnd.ms-powerpoint' => '.ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => '.pptx',
        'text/plain' => '.txt',
        'image/jpeg' => '.jpg',
        'image/png' => '.png',
        'application/zip' => '.zip'
    ];
    
    // Get extension from MIME type or use .bin as fallback
    $extension = $mimeToExt[$mimeType] ?? '.bin';
    $fileName = time() . '_assignment_file' . $extension;
    $filePath = $uploadDir . $fileName;

    if (file_put_contents($filePath, $fileData)) {
        $sql = "INSERT INTO assignment (title, description, teacher_id, class_id, deadline, file) VALUES (:title, :description, :teacher_id, :class_id, :deadline, :file)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':teacher_id', $data['teacher_id']);
        $stmt->bindParam(':class_id', $data['class_id']);
        $stmt->bindParam(':deadline', $data['deadline']);
        $stmt->bindParam(':file', $filePath);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "assignment created"]);
        } else {
            // Clean up uploaded file if database operation fails
            unlink($filePath);
            echo json_encode(["status" => "error", "message" => "Failed to create assignment"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload file"]);
    }
}

// Function to handle PUT request (Update operation)
function updateassignment($pdo): void {
    validateToken('teacher');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['title']) || !isset($data['description']) || !isset($data['teacher_id']) || !isset($data['class_id']) || !isset($data['deadline'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    // Get current file path from database
    $currentFile = '';
    $getFileSql = "SELECT file FROM assignment WHERE id = :id";
    $getFileStmt = $pdo->prepare($getFileSql);
    $getFileStmt->bindParam(':id', $data['id']);
    $getFileStmt->execute();
    $result = $getFileStmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $currentFile = $result['file'];
    }

    $filePath = $currentFile;
    
    // Handle file upload if new file is provided
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        // Create uploads directory if it doesn't exist
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Handle new file upload
        $file = $_FILES['file'];
        
        // Validate MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        
        // Map common MIME types to extensions
        $mimeToExt = [
            'application/pdf' => '.pdf',
            'application/msword' => '.doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => '.docx',
            'application/vnd.ms-excel' => '.xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => '.xlsx',
            'application/vnd.ms-powerpoint' => '.ppt',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => '.pptx',
            'text/plain' => '.txt',
            'image/jpeg' => '.jpg',
            'image/png' => '.png',
            'application/zip' => '.zip'
        ];
        
        // Get extension from MIME type or use .bin as fallback
        $extension = $mimeToExt[$mimeType] ?? '.bin';
        
        // Generate filename with correct extension
        $fileName = time() . '_' . pathinfo($file['name'], PATHINFO_FILENAME) . $extension;
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            // Delete old file if it exists and new file was uploaded successfully
            if ($currentFile && file_exists($currentFile)) {
                unlink($currentFile);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to upload file"]);
            return;
        }
    }

    $sql = "UPDATE assignment SET title = :title, description = :description, teacher_id = :teacher_id, class_id = :class_id, deadline = :deadline, file = :file WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':title', $data['title']);
    $stmt->bindParam(':description', $data['description']);
    $stmt->bindParam(':teacher_id', $data['teacher_id']);
    $stmt->bindParam(':class_id', $data['class_id']);
    $stmt->bindParam(':deadline', $data['deadline']);
    $stmt->bindParam(':file', $filePath);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "assignment updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update assignment"]);
    }
}

// Function to get single assignment by ID
function getassignment($pdo, int $id): void {
    $sql = "SELECT id, title, description, teacher_id, class_id, deadline, file, created_at, updated_at 
            FROM assignment WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $assignment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($assignment) {
        echo json_encode(["status" => "success", "data" => $assignment]);
    } else {
        echo json_encode(["status" => "error", "message" => "Assignment not found"]);
    }
}

// Function to handle DELETE request (Delete operation)
function deleteassignment($pdo): void {
    validateToken('teacher');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing assignment ID"]);
        return;
    }

    $sql = "DELETE FROM assignment WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "assignment deleted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete assignment"]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        getassignment($pdo, $id);
    } elseif (isset($_GET['user_id'])) {
        $userId = (int)$_GET['user_id'];
        getassignments_student($pdo, $userId);
    } else {
        getassignments($pdo);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    createassignment($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    updateassignment($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    deleteassignment($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
