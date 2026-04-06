<?php
require 'config.php';

// AJAX search parameters
$search = $_GET['search'] ?? '';
$zone = $_GET['zone'] ?? '';

$conditions = [];
$params = [];

if (!empty($search)) {
    $conditions[] = "(last_name LIKE ? OR first_name LIKE ? OR middle_name LIKE ?)";
    $params = array_fill(0, 3, "%$search%");
}

if (!empty($zone)) {
    $conditions[] = "zone = ?";
    $params[] = $zone;
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$stmt = $pdo->prepare("SELECT * FROM residents $where ORDER BY last_name ASC");
$stmt->execute($params);
$residents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Resident ID</th>
            <th>Name</th>
            <th>Sex</th>
            <th>Birthdate</th>
            <th>Zone</th>
            <th>Contact</th>
            <th>Remarks</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($residents as $index => $r): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= $r['resident_id'] ?></td>
            <td><?= htmlspecialchars("{$r['last_name']}, {$r['first_name']} {$r['middle_name']}") ?></td>
            <td><?= $r['sex'] ?></td>
            <td><?= $r['birthdate'] ?></td>
            <td><?= $r['zone'] ?></td>
            <td><?= $r['contact_number'] ?></td>
            <td><?= $r['remarks'] ?></td>
            <td>
                <button 
                    class="btn btn-sm btn-secondary"
                    data-bs-toggle="modal"
                    data-bs-target="#editResidentModal<?= $r['id'] ?>"
                >
                    Edit
                </button>
                <a href="delete_resident.php?id=<?= $r['id'] ?>" 
                onclick="return confirm('Are you sure you want to delete this resident?')" 
                class="btn btn-sm btn-danger">
                Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (count($residents) === 0): ?>
        <tr><td colspan="8" class="text-center">No matching residents found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>