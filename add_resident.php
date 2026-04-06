<?php
session_start();
require 'config.php';

// Only admin allowed
if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last_name      = trim($_POST['last_name']);
    $first_name     = trim($_POST['first_name']);
    $middle_name    = trim($_POST['middle_name']);
    $birthdate      = $_POST['birthdate'];
    $sex            = $_POST['sex'];
    $civil_status   = $_POST['civil_status'];
    $zone           = $_POST['zone'];
    $address        = trim($_POST['address']);
    $contact_number = trim($_POST['contact_number']);
    $remarks        = trim($_POST['remarks']);

    // Get last numeric resident_id (assumes format like R00001, R00002, etc.)
    $stmt = $pdo->query("SELECT resident_id FROM residents ORDER BY id DESC LIMIT 1");
    $lastIdRow = $stmt->fetch();
    $lastId = $lastIdRow ? $lastIdRow['resident_id'] : null;

    // Extract numeric part and increment
    if ($lastId && preg_match('/R-(\d+)/', $lastId, $matches)) {
        $nextIdNum = (int)$matches[1] + 1;
    } else {
        $nextIdNum = 1; // start from R00001
    }

    // Format: R00001, R00002...
    $newResidentId = 'R-' . str_pad($nextIdNum, 5, '0', STR_PAD_LEFT);

    // Simple validation
    if (!$last_name || !$first_name || !$birthdate || !$sex || !$zone) {
        // If something required is missing
        $_SESSION['error'] = "Missing required fields.";
        header("Location: residents.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO residents 
            (resident_id, last_name, first_name, middle_name, birthdate, sex, civil_status, zone, address, contact_number, remarks, photo)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $newResidentId, $last_name, $first_name, $middle_name, $birthdate, $sex, $civil_status, $zone, $address, $contact_number, $remarks, $photo
        ]);

        $_SESSION['success'] = "Resident added successfully with ID: $newResidentId";
        header("Location: residents.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: residents.php");
        exit;
    }

} else {
    header("Location: residents.php");
    exit;
}