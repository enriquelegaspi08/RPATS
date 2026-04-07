<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Fetch owners
$conditions = [];
$params = [];

if (!empty($_GET['search'])) {
    $conditions[] = "(owner LIKE ? OR admin LIKE ? OR address1 LIKE ?)";
    $searchTerm = '%' . $_GET['search'] . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$stmt = $pdo->prepare("SELECT * FROM owners $where ORDER BY owner ASC");
$stmt->execute($params);
$owners = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Owners Database</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Owners Database</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOwnerModal">+ Add Owner</button>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success text-center"><?= $_SESSION['success'];
                                                            unset($_SESSION['success']); ?></div>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger text-center"><?= $_SESSION['error'];
                                                        unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form id="filterForm" class="row g-2 mb-3">
            <div class="col-md-8">
                <input type="text" name="search" id="searchInput" class="form-control" placeholder="Search by name...">
            </div>
            <div class="col-md-4 d-flex">
                <button type="button" class="btn btn-outline-secondary me-2 w-100" id="resetBtn">Reset</button>
            </div>
        </form>

        <div id="ownerTable">
            <?php include 'owner_table.php'; ?>
        </div>
    </div>

    <!-- Add Owner Modal -->
    <div class="modal fade" id="addOwnerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="add_owner.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Owner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3 px-4">
                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="ownerLName" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">First Name</label>
                        <input type="text" name="ownerFName" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Address</label>
                        <input type="text" name="address1" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact No.</label>
                        <input type="text" name="telno1" class="form-control">
                    </div>
                </div>
                <div>
                    <div class="col-md-4">
                        <label class="form-label">Admin Last Name</label>
                        <input type="text" name="adminLName" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Admin First Name</label>
                        <input type="text" name="adminFName" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Address</label>
                        <input type="text" name="address2" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact No.</label>
                        <input type="text" name="telno2" class="form-control">
                    </div>
                </div>

                <div class="modal-footer px-4">
                    <button type="submit" class="btn btn-primary">Save Owner</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <?php foreach ($owners as $r): ?>
    <div class="modal fade" id="editOwnerModal<?= $r['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="edit_owner.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Owner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3 px-4">
                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="ownerLName" class="form-control" value="<?= htmlspecialchars($r['ownerLName']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">First Name</label>
                        <input type="text" name="ownerFName" class="form-control" value="<?= htmlspecialchars($r['ownerFName']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Address</label>
                        <input type="text" name="address1" class="form-control" value="<?= htmlspecialchars($r['address1']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact No.</label>
                        <input type="text" name="telno1" class="form-control" value="<?= htmlspecialchars($r['telno1']) ?>">
                    </div>
                </div>
                <div>
                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="adminLName" class="form-control" value="<?= htmlspecialchars($r['adminLName']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">First Name</label>
                        <input type="text" name="adminFName" class="form-control" value="<?= htmlspecialchars($r['adminFName']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Address</label>
                        <input type="text" name="address2" class="form-control" value="<?= htmlspecialchars($r['address2']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact No.</label>
                        <input type="text" name="telno2" class="form-control" value="<?= htmlspecialchars($r['telno2']) ?>">
                    </div>
                    
                </div>

                <div class="modal-footer px-4">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById('searchInput');
            const resetBtn = document.getElementById('resetBtn');

            function loadTable() {
                const search = searchInput.value;

                const params = new URLSearchParams({ search });

                fetch('owner_table.php?' + params)
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('ownerTable').innerHTML = html;
                    });
            }

            searchInput.addEventListener('input', () => {
                loadTable();
            });

            zoneSelect.addEventListener('change', () => {
                loadTable();
            });

            resetBtn.addEventListener('click', () => {
                searchInput.value = '';
                loadTable();
            });

            // Load initial
            loadTable();
        });
        </script>
        
</body>

</html>