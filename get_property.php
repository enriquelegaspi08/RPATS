<?php
require 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {

    $id = $_GET['id'] ?? 0;

    // MAIN QUERY
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.td_no,
            CONCAT(p.brgy_code, '-', p.arp_no) AS arp_no,
            CONCAT(p.brgy_code, '-', p.pin) AS pin,
            p.area,
            p.class_id,
            p.adj_market_value,
            p.assessed_value,

            o.owner,
            o.address1,
            o.admin,
            o.address2,

            l.ct_no,
            l.north,
            l.east,
            l.south,
            l.west,

            b.brgy_name

        FROM properties p
        LEFT JOIN owners o ON p.owner_id = o.owner_id
        LEFT JOIN land_property l ON p.id = l.property_id
        LEFT JOIN barangays b ON p.brgy_code = b.brgy_id
        WHERE p.id = ?
    ");

    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        echo json_encode(["error" => "No property found"]);
        exit;
    }

    // APPRAISAL
    $app = $pdo->prepare("
        SELECT sub_class, unit_value, sub_area, sub_mv
        FROM land_appraisal 
        WHERE property_id = ?
    ");
    $app->execute([$id]);

    $data['appraisal'] = $app->fetchAll(PDO::FETCH_ASSOC);

    // ASSESSMENT
    $app = $pdo->prepare("
        SELECT p.act_use, p.adj_market_value, p.assessed_value, a.ass_level 
        FROM properties p
        LEFT JOIN land_appraisal a ON p.id = a.property_id
        WHERE p.id = ?
    ");
    $app->execute([$id]);

    $data['assessment'] = $app->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data);

} catch (Exception $e) {
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}