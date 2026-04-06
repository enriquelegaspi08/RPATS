<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM residents WHERE id = ?");
    $stmt->execute([$_GET['id']]);

    $_SESSION['success'] = "Resident deleted.";
    header("Location: residents.php");
    exit;
} else {
    $_SESSION['error'] = "Missing resident ID.";
    header("Location: residents.php");
    exit;
}