<?php
require 'config.php';

$id = $_GET['id'];

// MAIN DATA
$stmt = $pdo->prepare("
    SELECT p.*, 
           o.owner, o.address1, 
           o.admin, o.address2,
           b.barangay_name
    FROM properties p
    LEFT JOIN owners o ON p.owner_id = o.id
    LEFT JOIN barangays b ON p.brgy_id = b.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// APPRAISAL DATA
$app = $pdo->prepare("SELECT * FROM property_appraisal WHERE property_id = ?");
$app->execute([$id]);

$data['appraisal'] = $app->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);