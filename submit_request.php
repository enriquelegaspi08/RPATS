<?php
session_start();
require 'config.php'; // This file should define your $pdo connection

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get data from the form
        $user_id        = $_SESSION['user_id'] ?? null;
        $document_type  = $_POST['document_type'] ?? '';

        $full_name      = $_POST['full_name'] ?? '';
        $barangay       = $_POST['barangay'] ?? null;
        $or_no          = $_POST['or_no'] ?? null;
        $purpose        = $_POST['purpose'] ?? null;
        $date_requested = $_POST['date_requested'] ?? null;

        // Prepare and execute SQL insert
        $stmt = $pdo->prepare("
            INSERT INTO document_requests (
                user_id, document_type, full_name, barangay, or_no, purpose, date_requested
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $user_id, $document_type, $full_name, $barangay, $or_no, $purpose, $date_requested
        ]);

        // Redirect with a success message
        header("Location: services.php?success=1");
        exit;
    } else {
        throw new Exception("Invalid request method.");
    }
} catch (Exception $e) {
    echo "Error submitting request: " . $e->getMessage();
}
?>