<?php
// Include the database configuration and validation
include('db.php');
include('validation.php');

// Set Content-Type to JSON for API responses
header('Content-Type: application/json');

// Function to handle GET request (Read operation) - Teacher only
function getGrades($pdo): void {
    validateToken('teacher');
    $sql = "SELECT 
                g.id AS grade_id,
                g.assignment_submission_id, 
                g.grade, 
                g.feedback, 
                g.created_at AS grade_created_at, 
                s.id AS submission_id,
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
            ORDER BY g.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $grade = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $grade]);
}

// Function to handle POST request (Create operation) - Teacher only
function createGrade($pdo): void {
    validateToken('teacher');
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Ensure the required fields are provided
    if (!isset($data['assignment_submission_id']) || !isset($data['grade']) || !isset($data['feedback'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    try {
        $sql = "INSERT INTO grade (assignment_submission_id, grade, feedback) VALUES (:assignment_submission_id, :grade, :feedback)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':assignment_submission_id', $data['assignment_submission_id']);
        $stmt->bindParam(':grade', $data['grade']);
        $stmt->bindParam(':feedback', $data['feedback']);

        if ($stmt->execute()) {
            // Return the newly created grade ID
            $gradeId = $pdo->lastInsertId();
            echo json_encode([
                "status" => "success", 
                "message" => "Grade created successfully",
                "grade_id" => $gradeId
            ]);
        } else {
            throw new Exception("Database execution failed");
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Failed to create grade: " . $e->getMessage()]);
    }
}

// Function to handle PUT request (Update operation) - Teacher only
function updateGrade($pdo): void {
    validateToken('teacher');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['assignment_submission_id']) || !isset($data['grade']) || !isset($data['feedback'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        return;
    }

    try {
        $sql = "UPDATE grade SET assignment_submission_id = :assignment_submission_id, grade = :grade, feedback = :feedback WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':assignment_submission_id', $data['assignment_submission_id']);
        $stmt->bindParam(':grade', $data['grade']);
        $stmt->bindParam(':feedback', $data['feedback']);

        if ($stmt->execute()) {
            echo json_encode([
                "status" => "success", 
                "message" => "Grade updated successfully",
                "grade_id" => $data['id']
            ]);
        } else {
            throw new Exception("Database execution failed");
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Failed to update grade: " . $e->getMessage()]);
    }
}

// Function to handle DELETE request (Delete operation) - Teacher only
function deleteGrade($pdo): void {
    validateToken('teacher');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing grade ID"]);
        return;
    }

    try {
        $sql = "DELETE FROM grade WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $data['id']);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Grade deleted successfully"]);
        } else {
            throw new Exception("Database execution failed");
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Failed to delete grade: " . $e->getMessage()]);
    }
}

// Handle the API request based on the method
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    getGrades($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    createGrade($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    updateGrade($pdo);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    deleteGrade($pdo);
} else {
    // Return 405 Method Not Allowed if the HTTP method is not supported
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>
