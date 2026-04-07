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
    $owner          = trim($_POST['owner']);
    $ownerLName     = trim($_POST['ownerLName']);
    $ownerFName     = trim($_POST['ownerFName']);
    $address1       = trim($_POST['address1']);
    $telno1         = trim($_POST['telno1']);
    $admin          = trim($_POST['admin']);
    $adminLName     = trim($_POST['adminLName']);
    $adminFName     = trim($_POST['adminFName']);
    $address2       = trim($_POST['address2']);
    $telno2         = trim($_POST['telno2']);

    // Get last numeric id
    $stmt = $pdo->query("SELECT id FROM owners ORDER BY id DESC LIMIT 1");
    $lastIdRow = $stmt->fetch();
    $lastId = $lastIdRow ? $lastIdRow['id'] : null;

    $newResidentId = $lastId + 1;

    // Simple validation
    if (!$last_name || !$first_name || !$birthdate || !$sex || !$zone) {
        // If something required is missing
        $_SESSION['error'] = "Missing required fields.";
        header("Location: residents.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO owners 
            (id, owner, ownerLName, ownerFName, address1, telno1, admin, adminLName, adminFName, address2, telno2)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $newResidentId, $owner, $ownerLName, $ownerFName, $address1, $telno1, $admin, $adminLName, $adminFName, $address2, $telno2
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