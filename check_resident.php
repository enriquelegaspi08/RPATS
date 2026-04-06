<?php
require 'config.php';

header('Content-Type: application/json');

if (isset($_GET['resident_id'])) {
    $resident_id = trim($_GET['resident_id']);

    $stmt = $pdo->prepare("SELECT * FROM residents WHERE resident_id = ?");
    $stmt->execute([$resident_id]);

    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode([
            "status" => "found",
            "data" => [
                "full_name" => $row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name'],
                "birthdate" => $row['birthdate'],
                "sex" => $row['sex'],
                "zone" => $row['zone'],
                "contact_number" => $row['contact_number']
            ]
        ]);
    } else {
        echo json_encode(["status" => "not_found"]);
    }
}
?>