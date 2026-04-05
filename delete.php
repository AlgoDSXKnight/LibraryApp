<?php
require 'db.php';

$student_id = intval($_GET['id'] ?? 0);

if ($student_id > 0) {
    // Delete student. Because of ON DELETE CASCADE in our database.sql setup, 
    // the related issued_books will also be removed.
    $stmt = $conn->prepare("DELETE FROM Students WHERE student_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to view.php
header("Location: view.php");
exit;
?>
