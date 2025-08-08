<?php
// Include the database configuration
include('db.php');
include('validation.php');

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// Function to handle GET request (Read operation)
function getassignment_submissions($pdo): void {
    validateToken('teacher');
    $sql = "SELECT 
                assignment_submission.*,
                user.first_name,
                user.last_name,
                user.class,
                user.email,
                assignment.title AS assignment_title,
                assignment.file AS assignment_file,
                grade.id AS grade_id,
                grade.grade,
                grade.feedback,
                CASE 
                    WHEN grade.id IS NULL THEN 'not graded'
                    ELSE 'graded'
                END AS status
            FROM assignment_submission
            JOIN user ON assignment_submission.user_id = user.id
            JOIN assignment ON assignment_submission.assignment_id = assignment.id
            LEFT JOIN grade ON assignment_submission.id = grade.assignment_submission_id
            ORDER BY assignment_submission.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $assignment_submission = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $assignment_submission]);
}

// Function to get single assignment submission by assignment_id
function getassignment_submission_by_assignment_id($pdo, $assignment_id): void {
    validateToken('teacher');
    $sql = "SELECT 
                assignment_submission.*,
                user.first_name,
                user.last_name,
                user.class,
                user.email,
                assignment.title,
                assignment.file,
                grade.id AS grade_id,
                grade.grade,
                grade.feedback,
                CASE 
                    WHEN grade.id IS NULL THEN 'not graded'
                    ELSE 'graded'
                END AS status
            FROM assignment_submission
            JOIN user ON assignment_submission.user_id = user.id
            JOIN assignment ON assignment_submission.assignment_id = assignment.id
            LEFT JOIN grade ON assignment_submission.id = grade.assignment_submission_id
            WHERE assignment_submission.assignment_id = :assignment_id
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':assignment_id', $assignment_id);
    $stmt->execute();
    $assignment_submission = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($assignment_submission) {
        echo json_encode(["status" => "success", "data" => $assignment_submission]);
    } else {
        echo json_encode(["status" => "error", "message" => "Assignment submission not found"]);
    }
}

// Function to handle POST request (Create operation)
function creatassignment_submission($pdo) {
    validateToken('student');
    // Check if file was uploaded
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(["status" => "error", "message" => "No file uploaded or upload error"]);
        return;
    }

    // Validate file
    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($_FILES['file']['type'], $allowedTypes)) {
        echo json_encode(["status" => "error", "message" => "Invalid file type. Only PDF and Word documents are allowed"]);
        return;
    }

    if ($_FILES['file']['size'] > $maxSize) {
        echo json_encode(["status" => "error", "message" => "File too large. Maximum size is 5MB"]);
        return;
    }

    // Generate unique filename
    $extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('submission_', true) . '.' . $extension;
    $uploadPath = 'uploads/' . $filename;

    // Move uploaded file
    if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
        echo json_encode(["status" => "error", "message" => "Failed to save file"]);
        return;
    }

    // Get other form data
    $user_id = $_POST['user_id'];
    $assignment_id = $_POST['assignment_id'];

    // Insert into database
    $sql = "INSERT INTO assignment_submission(user_id, assignment_id, file_url) VALUES (:user_id, :assignment_id, :file_url)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':assignment_id', $assignment_id);
    $stmt->bindParam(':file_url', $uploadPath);
   
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "assignment_submission created"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create assignment_submission"]);
    }
}

// Function to handle PUT request (Update operation)
function updateassignment_submission($pdo) {
    validateToken('student');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['user_id']) || !isset($data['assignment_id']) || !isset($data['file_url']) ) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    $sql = "UPDATE assignment_submission SET user_id = :user_id, assignment_id = :assignment_id, file_url = :file_url WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':user_id', $data['user_id']);
    $stmt->bindParam(':assignment_id', $data['assignment_id']);
    $stmt->bindParam(':file_url', $data['file_url']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "assignment_submission updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update assignment_submission"]);
    }
}

// Function to handle DELETE request (Delete operation)
function deleteassignment_submission($pdo) {
    validateToken('student');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing ID"]);
        return;
    }

    $sql = "DELETE FROM assignment_submission WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $data['id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "assignment_submission deleted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete assignment_submission"]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    getassignment_submissions($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    creatassignment_submission($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    updateassignment_submission($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    deleteassignment_submission($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
