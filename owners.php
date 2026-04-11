<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}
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
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOwnerModal">
                + Add Owner
            </button>
            <button class="btn btn-success" onclick="exportExcel()">
                Export to Excel
            </button>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>   

    <!-- SEARCH -->
    <div class="row mb-3">
        <div class="col-md-8">
            <input type="text" id="searchInput" class="form-control" placeholder="Search owner...">
        </div>
        <div class="col-md-4 d-flex">
            <button class="btn btn-outline-secondary w-100" id="resetBtn">Reset</button>
        </div>
    </div> 

    <!-- TABLE -->
    <div id="ownerTable"></div>

</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addOwnerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" action="add_owner.php" method="POST">
            <div class="modal-header">
                <h5 class="modal-title">Add New Owner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-3 px-4">
                <div class="col-md-4">
                    <label>Last Name</label>
                    <input type="text" name="ownerLName" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>First Name</label>
                    <input type="text" name="ownerFName" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Address</label>
                    <input type="text" name="address1" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Contact</label>
                    <input type="text" name="telno1" class="form-control">
                </div>
            </div>

            <div class="modal-body row g-3 px-4">
                <div class="col-md-4">
                    <label>Admin Last Name</label>
                    <input type="text" name="adminLName" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Admin First Name</label>
                    <input type="text" name="adminFName" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Address</label>
                    <input type="text" name="address2" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Contact</label>
                    <input type="text" name="telno2" class="form-control">
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= EDIT MODAL (SINGLE) ================= -->
<div class="modal fade" id="editOwnerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" action="edit_owner.php" method="POST">
            <input type="hidden" name="id" id="edit_id">

            <div class="modal-header">
                <h5>Edit Owner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-3 px-4">
                <div class="col-md-4">
                    <label>Last Name</label>
                    <input type="text" id="edit_ownerLName" name="ownerLName" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>First Name</label>
                    <input type="text" id="edit_ownerFName" name="ownerFName" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Address</label>
                    <input type="text" id="edit_address1" name="address1" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Contact</label>
                    <input type="text" id="edit_telno1" name="telno1" class="form-control">
                </div>
            </div>

            <div class="modal-body row g-3 px-4">
                <div class="col-md-4">
                    <label>Admin Last Name</label>
                    <input type="text" id="edit_adminLName" name="adminLName" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Admin First Name</label>
                    <input type="text" id="edit_adminFName" name="adminFName" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Address</label>
                    <input type="text" id="edit_address2" name="address2" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Contact</label>
                    <input type="text" id="edit_telno2" name="telno2" class="form-control">
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
let currentPage = 1;
let currentSort = 'owner';
let currentOrder = 'ASC';
let timer;

// LOAD TABLE
window.loadTable = function(page = 1) {
    currentPage = page;

    const search = document.getElementById("searchInput").value;

    const params = new URLSearchParams({
        search: search,
        page: page,
        sort: currentSort,
        order: currentOrder
    });

    fetch('owners_table.php?' + params)
        .then(res => res.text())
        .then(html => {
            document.getElementById("ownerTable").innerHTML = html;
        });
};

// SORT
window.sortTable = function(column) {
    if (currentSort === column) {
        currentOrder = (currentOrder === 'ASC') ? 'DESC' : 'ASC';
    } else {
        currentSort = column;
        currentOrder = 'ASC';
    }
    loadTable(1);
};

// SEARCH (DEBOUNCE)
document.getElementById("searchInput").addEventListener("keyup", function () {
    clearTimeout(timer);
    timer = setTimeout(() => {
        loadTable(1);
    }, 300);
});

// RESET
document.getElementById("resetBtn").addEventListener("click", () => {
    document.getElementById("searchInput").value = '';
    loadTable(1);
});

function editOwner(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_ownerLName').value = data.ownerLName;
    document.getElementById('edit_ownerFName').value = data.ownerFName;
    document.getElementById('edit_address1').value = data.address1;
    document.getElementById('edit_telno1').value = data.telno1;
    document.getElementById('edit_adminLName').value = data.adminLName;
    document.getElementById('edit_adminFName').value = data.adminFName;
    document.getElementById('edit_address2').value = data.address2;
    document.getElementById('edit_telno2').value = data.telno2;

    new bootstrap.Modal(document.getElementById('editOwnerModal')).show();
}

// EXPORT
function exportExcel() {
    const search = document.getElementById("searchInput").value;
    window.location.href = `export_owners.php?search=${encodeURIComponent(search)}`;
}

// INITIAL LOAD
loadTable();
</script>

</body>
</html>