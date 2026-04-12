<?php
require 'config.php';

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// SEARCH
$conditions = [];
$params = [];

if (!empty($search)) {
    $conditions[] = "(p.td_no LIKE ? OR p.arp_no LIKE ? OR o.owner LIKE ? OR o.admin LIKE ?)";
    $params = array_merge($params, [
        "%$search%",
        "%$search%",
        "%$search%",
        "%$search%"
    ]);
}

// always exclude td_no = 0
$conditions[] = "p.td_no <> 0";

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

// COUNT
$countStmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM properties p
    LEFT JOIN owners o ON p.owner_id = o.owner_id
    $where
");
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// FETCH DATA
$stmt = $pdo->prepare("
    SELECT 
        p.id,
        p.td_no,
        CONCAT(p.brgy_code, '-', p.pin) AS pin,
        CONCAT(p.brgy_code, '-', p.arp_no) AS arp_no,        
        p.adj_market_value,
        p.assessed_value,
        o.owner,
        o.admin
    FROM properties p
    LEFT JOIN owners o ON p.owner_id = o.owner_id
    $where
    ORDER BY p.td_no ASC
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered table-striped">
    <thead class="table-light text-center">
        <tr>
            <th>TD No.</th>
            <th>PIN</th>
            <th>ARP No.</th>
            <th>Owner</th>
            <th>Admin</th>
            <th>Market Value</th>
            <th>Assessed Value</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php if ($data): ?>
            <?php foreach ($data as $r): ?>
            <tr>
                <td class="text-center"><?= htmlspecialchars($r['td_no']) ?></td>
                <td class="text-center"><?= htmlspecialchars($r['pin']) ?></td>
                <td class="text-center"><?= htmlspecialchars($r['arp_no']) ?></td>
                <td><?= htmlspecialchars($r['owner']) ?></td>
                <td><?= htmlspecialchars($r['admin']) ?></td>
                <td class="text-end"><?= number_format($r['adj_market_value'], 2) ?></td>
                <td class="text-end"><?= number_format($r['assessed_value'], 2) ?></td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info"
                        onclick="viewProperty(<?= $r['id'] ?>)">
                        View
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">No records found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- PAGINATION -->
<nav>
<ul class="pagination justify-content-center">

<li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
    <a class="page-link" href="#" onclick="loadTD(<?= $page - 1 ?>); return false;">&laquo;</a>
</li>

<?php
$range = 2;
$start = max(1, $page - $range);
$end = min($totalPages, $page + $range);

if ($start > 1) {
    echo '<li class="page-item"><a class="page-link" href="#" onclick="loadTD(1); return false;">1</a></li>';
    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
}

for ($i = $start; $i <= $end; $i++): ?>
    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
        <a class="page-link" href="#" onclick="loadTD(<?= $i ?>); return false;"><?= $i ?></a>
    </li>
<?php endfor;

if ($end < $totalPages) {
    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
    echo '<li class="page-item"><a class="page-link" href="#" onclick="loadTD('.$totalPages.'); return false;">'.$totalPages.'</a></li>';
}
?>

<li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
    <a class="page-link" href="#" onclick="loadTD(<?= $page + 1 ?>); return false;">&raquo;</a>
</li>

</ul>
</nav>