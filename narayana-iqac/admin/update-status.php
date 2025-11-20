<?php
require '../db.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bioid = $_POST['bioid'];
    
    // Fetch current status
    $sql = "SELECT status FROM faculty_registration WHERE bioid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $bioid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row) {
        $newStatus = $row['status'] == 1 ? 0 : 1;
        
        // Update status
        $updateSql = "UPDATE faculty_registration SET status = ? WHERE bioid = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param('is', $newStatus, $bioid);
        
        if ($updateStmt->execute()) {
            echo 'success';
        } else {
            echo 'error';
        }
    } else {
        echo 'error';
    }
}
?>
