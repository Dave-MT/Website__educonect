<?php
// Include the database configuration and validation
include('db.php');
include('validation.php');

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// Function to handle GET request for student grades
function getStudentGrades($pdo): void {
    // Validate student token and get user ID
    $tokenData = validateToken('student');
    if (!isset($tokenData->id)) {
        echo json_encode(["status" => "error", "message" => "Invalid token data"]);
        return;
    }
    $userId = $tokenData->id;

    $sql = "SELECT 
                g.id, 
                g.assignment_submission_id, 
                g.grade, 
                g.feedback, 
                g.created_at AS grade_created_at, 
                g.updated_at AS grade_updated_at,
                s.file_url AS submission_file,
                s.created_at AS submission_created_at,
                a.id AS assignment_id,
                a.title AS assignment_title,
                a.description AS assignment_description,
                a.deadline AS assignment_deadline,
                a.file AS assignment_file,
                u.id AS user_id,
                u.first_name AS user_first_name,
                u.last_name AS user_last_name,
                u.email AS user_email
            FROM grade g
            JOIN assignment_submission s ON g.assignment_submission_id = s.id
            JOIN assignment a ON s.assignment_id = a.id
            JOIN user u ON s.user_id = u.id
            WHERE u.id = :user_id
            ORDER BY g.created_at DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    $grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $grades]);
}

// Handle the API request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    getStudentGrades($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
