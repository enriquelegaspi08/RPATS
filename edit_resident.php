<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id             = $_POST['id'];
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
    $photo = $r['photo']; // fallback to existing

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['photo']['tmp_name'];
        $fileName = basename($_FILES['photo']['name']);
        $targetDir = 'resident_photos/';
        $targetPath = $targetDir . time() . '_' . $fileName;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if (move_uploaded_file($tmpName, $targetPath)) {
            $photo = $targetPath;
        }
    }

    $stmt = $pdo->prepare("
        UPDATE residents SET
            last_name = ?, first_name = ?, middle_name = ?,
            birthdate = ?, sex = ?, civil_status = ?,
            zone = ?, address = ?, contact_number = ?, remarks = ?, photo = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $last_name, $first_name, $middle_name,
        $birthdate, $sex, $civil_status,
        $zone, $address, $contact_number, $remarks, $photo,
        $id
    ]);

    $_SESSION['success'] = "Resident updated successfully.";
    header("Location: residents.php");
    exit;
}