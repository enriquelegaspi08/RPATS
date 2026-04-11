<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    $ownerLName = trim($_POST['ownerLName']);
    $ownerFName = trim($_POST['ownerFName']);
    $owner = $ownerLName . ", " . $ownerFName;

    $address1 = trim($_POST['address1']);
    $telno1   = trim($_POST['telno1']);

    $adminLName = trim($_POST['adminLName']);
    $adminFName = trim($_POST['adminFName']);
    $admin = $adminLName . ", " . $adminFName;

    $address2 = trim($_POST['address2']);
    $telno2   = trim($_POST['telno2']);

    if ($id > 0) {

        $stmt = $pdo->prepare("
            UPDATE owners SET
                owner = ?, 
                ownerLName = ?, 
                ownerFName = ?,
                address1 = ?, 
                telno1 = ?, 
                admin = ?,
                adminLName = ?, 
                adminFName = ?, 
                address2 = ?, 
                telno2 = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $owner, $ownerLName, $ownerFName,
            $address1, $telno1, $admin,
            $adminLName, $adminFName, $address2, $telno2,
            $id
        ]);

        $_SESSION['success'] = "Owner updated successfully.";

    } else {
        $_SESSION['error'] = "Invalid owner ID.";
    }

    header("Location: owners.php");
    exit;
}