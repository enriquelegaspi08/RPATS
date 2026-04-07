<?php
require 'config.php';

// AJAX search parameters
$search = $_GET['search'] ?? '';

$conditions = [];
$params = [];

if (!empty($search)) {
    $conditions[] = "(owner LIKE ? OR admin LIKE ? OR address1 LIKE ?)";
    $params = array_fill(0, 3, "%$search%");
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$stmt = $pdo->prepare("SELECT * FROM owners $where ORDER BY owner ASC");
$stmt->execute($params);
$owners = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            
            <th>Owner's Name</th>
            <th>Owner's Address</th>
            <th>Owner's Contact</th>
            <th>Administrator's Name</th>
            <th>Administrator's Address</th>
            <th>Administrator's Contact</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($owners as $index => $r): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= $r['owner'] ?></td>
            <td><?= $r['address1'] ?></td>
            <td><?= $r['telno1'] ?></td>
            <td><?= $r['admin'] ?></td>
            <td><?= $r['address2'] ?></td>
            <td><?= $r['telno2'] ?></td>
            <td>
                <button 
                    class="btn btn-sm btn-secondary"
                    data-bs-toggle="modal"
                    data-bs-target="#editOwnerModal<?= $r['id'] ?>"
                >
                    Edit
                </button>
                <a href="delete_owner.php?id=<?= $r['id'] ?>" 
                onclick="return confirm('Are you sure you want to delete this resident?')" 
                class="btn btn-sm btn-danger">
                Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (count($owners) === 0): ?>
        <tr><td colspan="8" class="text-center">No matching owners found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>