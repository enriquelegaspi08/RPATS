<?php
require 'config.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=owners.xls");

$search = $_GET['search'] ?? '';

$where = '';
$params = [];

if ($search) {
    $where = "WHERE owner LIKE ? OR admin LIKE ?";
    $params = ["$search%", "$search%"];
}

$stmt = $pdo->prepare("
    SELECT owner, address1, telno1, admin, address2, telno2
    FROM owners $where
    ORDER BY owner ASC
");
$stmt->execute($params);

echo "Owner\tAddress\tContact\tAdmin\tAdmin Address\tAdmin Contact\n";

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo implode("\t", $row) . "\n";
}