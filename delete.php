<?php
require 'db.php';

// Check if ID exists in URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare DELETE query (safe from SQL injection)
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");

    if ($stmt->execute([$id])) {
        // Redirect back after deletion
        header("Location: index.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting record.";
    }
} else {
    echo "Invalid ID.";
}
?>