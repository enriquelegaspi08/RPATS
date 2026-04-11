<?php
require 'config.php';

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;

// Prevent invalid page
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

$conditions = [];
$params = [];

if (!empty($search)) {
    $conditions[] = "(ownerLName LIKE ? OR ownerFName LIKE ? OR adminFName LIKE ? OR adminLName LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

// Get total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM owners $where");
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();

// Prevent division issues
$totalPages = ($totalRows > 0) ? ceil($totalRows / $limit) : 1;

// Fix page overflow
if ($page > $totalPages) $page = $totalPages;

// Get paginated data
$stmt = $pdo->prepare("
    SELECT id, owner, address1, telno1, admin, address2, telno2,
           ownerLName, ownerFName, adminLName, adminFName
    FROM owners 
    $where 
    ORDER BY owner ASC 
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$owners = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- DEBUG (optional, remove later) -->
<div class="text-muted small mb-2">
    Page: <?= $page ?> | Showing <?= $offset + 1 ?> - <?= min($offset + $limit, $totalRows) ?> of <?= $totalRows ?>
</div>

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
        <?php if (count($owners) > 0): ?>
            <?php foreach ($owners as $index => $r): ?>
            <tr>
                <td><?= $offset + $index + 1 ?></td>
                <td><?= htmlspecialchars($r['owner']) ?></td>
                <td><?= htmlspecialchars($r['address1']) ?></td>
                <td><?= htmlspecialchars($r['telno1']) ?></td>
                <td><?= htmlspecialchars($r['admin']) ?></td>
                <td><?= htmlspecialchars($r['address2']) ?></td>
                <td><?= htmlspecialchars($r['telno2']) ?></td>
                <td>
                    <button 
                        class="btn btn-sm btn-secondary"
                        onclick='editOwner(<?= json_encode($r) ?>)'
                    >
                        Edit
                    </button>
                    <a href="delete_owner.php?id=<?= $r['id'] ?>" 
                       onclick="return confirm('Delete this record?')" 
                       class="btn btn-sm btn-danger">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-muted">
                    No records found
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav>
<ul class="pagination justify-content-center">

<li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
    <a class="page-link" href="#" onclick="loadTable(<?= $page - 1 ?>); return false;">&laquo;</a>
</li>

<?php
$range = 2;
$start = max(1, $page - $range);
$end = min($totalPages, $page + $range);

if ($start > 1) {
    echo '<li class="page-item"><a class="page-link" href="#" onclick="loadTable(1); return false;">1</a></li>';
    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
}

for ($i = $start; $i <= $end; $i++): ?>
    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
        <a class="page-link" href="#" onclick="loadTable(<?= $i ?>); return false;"><?= $i ?></a>
    </li>
<?php endfor;

if ($end < $totalPages) {
    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
    echo '<li class="page-item"><a class="page-link" href="#" onclick="loadTable('.$totalPages.'); return false;">'.$totalPages.'</a></li>';
}
?>

<li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
    <a class="page-link" href="#" onclick="loadTable(<?= $page + 1 ?>); return false;">&raquo;</a>
</li>

</ul>
</nav>