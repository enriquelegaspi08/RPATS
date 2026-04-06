<?php
session_start();
require 'config.php'; // This file should define your $pdo connection

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get data from the form
        $user_id        = $_SESSION['user_id'] ?? null;
        $document_type  = $_POST['document_type'] ?? '';

        $full_name      = $_POST['full_name'] ?? $_POST['name'] ?? '';
        $age            = $_POST['age'] ?? null;
        $dob            = $_POST['dob'] ?? null;
        $sex            = $_POST['sex'] ?? null;
        $civil_status   = $_POST['civil_status'] ?? null;
        $zone           = $_POST['zone'] ?? null;
        $citizenship    = $_POST['citizenship'] ?? null;
        $occupation     = $_POST['occupation'] ?? null;
        $mother         = $_POST['mother'] ?? null;
        $father         = $_POST['father'] ?? null;
        $spouse         = $_POST['spouse'] ?? null;
        $purpose        = $_POST['purpose'] ?? null;
        $death_place    = $_POST['death_place'] ?? null;
        $death_date     = $_POST['death_date'] ?? null;
        $death_time     = $_POST['death_time'] ?? null;
        $resident_id    = $_POST['resident_id'] ?? null;

        // Prepare and execute SQL insert
        $stmt = $pdo->prepare("
            INSERT INTO document_requests (
                user_id, document_type, resident_id, full_name, age, date_of_birth, sex, civil_status, zone,
                citizenship, occupation, mother, father, spouse,
                purpose, death_place, death_date, death_time
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $user_id, $document_type, $resident_id, $full_name, $age, $dob, $sex, $civil_status, $zone,
            $citizenship, $occupation, $mother, $father, $spouse,
            $purpose, $death_place, $death_date, $death_time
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