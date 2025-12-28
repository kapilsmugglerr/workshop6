<?php
// Delete Student Handler
// Workshop 6: PHP & MySQL CRUD Application
require_once 'db.php';

// Get student ID from URL
$id = $_GET['id'] ?? 0;

if (empty($id)) {
    header("Location: index.php?msg=error");
    exit();
}

// Delete student using prepared statement for security
try {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?msg=error");
    }
} catch(PDOException $e) {
    header("Location: index.php?msg=error");
}
exit();
?>
