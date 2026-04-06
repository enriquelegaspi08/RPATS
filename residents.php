<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Fetch residents
$conditions = [];
$params = [];

if (!empty($_GET['search'])) {
    $conditions[] = "(last_name LIKE ? OR first_name LIKE ? OR middle_name LIKE ?)";
    $searchTerm = '%' . $_GET['search'] . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if (!empty($_GET['zone'])) {
    $conditions[] = "zone = ?";
    $params[] = $_GET['zone'];
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$stmt = $pdo->prepare("SELECT * FROM residents $where ORDER BY last_name ASC");
$stmt->execute($params);
$residents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Resident Database</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Resident Database</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addResidentModal">+ Add Resident</button>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success text-center"><?= $_SESSION['success'];
                                                            unset($_SESSION['success']); ?></div>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger text-center"><?= $_SESSION['error'];
                                                        unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form id="filterForm" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" id="searchInput" class="form-control" placeholder="Search by name...">
            </div>
            <div class="col-md-4">
                <select name="zone" id="zoneSelect" class="form-select">
                    <option value="">All Zones</option>
                    <?php foreach (['Zone 1','Zone 2','Zone 3','Zone 4','Zone 5','Zone 6'] as $z): ?>
                        <option value="<?= $z ?>"><?= $z ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex">
                <button type="button" class="btn btn-outline-secondary me-2 w-100" id="resetBtn">Reset</button>
            </div>
        </form>

        <div id="residentTable">
            <?php include 'resident_table.php'; ?>
        </div>
    </div>

    <!-- Add Resident Modal -->
    <div class="modal fade" id="addResidentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="add_resident.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Resident</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3 px-4">
                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sex</label>
                        <select name="sex" class="form-select" required>
                            <option value="" disabled selected>Select</option>
                            <option>Male</option>
                            <option>Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Civil Status</label>
                        <select name="civil_status" class="form-select">
                            <option value="" disabled selected>Select</option>
                            <option>Single</option>
                            <option>Married</option>
                            <option>Widowed</option>
                            <option>Separated</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Zone</label>
                        <select name="zone" class="form-select" required>
                            <option value="" disabled selected>Select</option>
                            <option>Zone 1</option>
                            <option>Zone 2</option>
                            <option>Zone 3</option>
                            <option>Zone 4</option>
                            <option>Zone 5</option>
                            <option>Zone 6</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Upload Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <?php if (!empty($r['photo'])): ?>
                            <small>Current: <?= htmlspecialchars($r['photo']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="modal-footer px-4">
                    <button type="submit" class="btn btn-primary">Save Resident</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <?php foreach ($residents as $r): ?>
    <div class="modal fade" id="editResidentModal<?= $r['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="edit_resident.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Resident</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3 px-4">
                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($r['last_name']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($r['first_name']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($r['middle_name']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control" value="<?= $r['birthdate'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sex</label>
                        <select name="sex" class="form-select" required>
                            <option <?= $r['sex'] === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option <?= $r['sex'] === 'Female' ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Civil Status</label>
                        <select name="civil_status" class="form-select">
                            <?php foreach (['Single', 'Married', 'Widowed', 'Separated'] as $status): ?>
                                <option <?= $r['civil_status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Zone</label>
                        <select name="zone" class="form-select" required>
                            <?php foreach (['Zone 1','Zone 2','Zone 3','Zone 4','Zone 5','Zone 6'] as $z): ?>
                                <option <?= $r['zone'] === $z ? 'selected' : '' ?>><?= $z ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($r['contact_number']) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($r['address']) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"><?= htmlspecialchars($r['remarks']) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Upload Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <?php if (!empty($r['photo'])): ?>
                            <small>Current: <?= htmlspecialchars($r['photo']) ?></small>
                        <?php endif; ?>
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
            const zoneSelect = document.getElementById('zoneSelect');
            const resetBtn = document.getElementById('resetBtn');

            function loadTable() {
                const search = searchInput.value;
                const zone = zoneSelect.value;

                const params = new URLSearchParams({ search, zone });

                fetch('resident_table.php?' + params)
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('residentTable').innerHTML = html;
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
                zoneSelect.value = '';
                loadTable();
            });

            // Load initial
            loadTable();
        });
        </script>
        
</body>

</html>