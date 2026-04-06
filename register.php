<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $address  = trim($_POST['address']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        echo "Passwords do not match.";
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, address, email, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $address, $email, $hashedPassword]);

        // Optional: log them in right away
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $name;
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // duplicate entry
            echo "Email is already registered.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>