<?php
require 'db.php';

try {
    // Update password column to store hashed passwords
    $sql = "ALTER TABLE user MODIFY password VARCHAR(255) NOT NULL";
    $pdo->exec($sql);
    
    // Hash existing passwords
    $stmt = $pdo->query("SELECT id, password FROM user");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hashedPassword = password_hash($row['password'], PASSWORD_DEFAULT);
        $updateStmt = $pdo->prepare("UPDATE user SET password = ? WHERE id = ?");
        $updateStmt->execute([$hashedPassword, $row['id']]);
    }
    
    echo "Password schema updated successfully and existing passwords hashed.\n";
} catch (PDOException $e) {
    die("Error updating password schema: " . $e->getMessage());
}
