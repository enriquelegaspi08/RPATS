<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type'])) {
    header("Location: index.php");
    exit;
}

// GET VIEW
$view = $_GET['view'] ?? 'td'; // default view

if (!isset($_GET['view'])) {
    header("Location: records.php?view=td");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Records</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <h3 class="mb-3">
        <?php
        switch ($view) {
            case 'td': echo "List of RPU's by TD No."; break;
            case 'tmcr': echo "TMCR VIEW"; break;
            case 'orf': echo "ORF VIEW"; break;
            case 'ar': echo "AR VIEW"; break;
            default: echo "RECORDS"; break;
        }
        ?>
    </h3>

    <div class="container">

    <!-- SEARCH -->
    <div class="row mb-3">
        <div class="col-md-8">
            <input type="text" id="tdSearch" class="form-control" placeholder="Search TD, Owner, Admin...">
        </div>
        <div class="col-md-4">
            <button class="btn btn-outline-secondary w-100" id="tdReset">Reset</button>
        </div>
    </div>

    <!-- TABLE -->
    <div id="tdTable"></div>

    </div>

    <div class="modal fade" id="viewPropertyModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Property Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- PROPERTY NUMBERS -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>TD No.</label>
                            <input type="text" id="view_tdno" class="form-control" readonly>
                        </div>
                        <div class="col-md-4">
                            <label>ARP No.</label>
                            <input type="text" id="view_arpno" class="form-control" readonly>
                        </div>
                        <div class="col-md-4">
                            <label>PIN</label>
                            <input type="text" id="view_pin" class="form-control" readonly>
                        </div>
                    </div>

                    <!-- OWNER -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Owner</label>
                            <input type="text" id="view_owner" class="form-control" readonly>
                        </div>
                        <div class="col-md-6">
                            <label>Owner Address</label>
                            <input type="text" id="view_owner_address" class="form-control" readonly>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label>Admin</label>
                            <input type="text" id="view_admin" class="form-control" readonly>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>Admin Address</label>
                            <input type="text" id="view_admin_address" class="form-control" readonly>
                        </div>
                    </div>

                    <!-- TABS -->
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabInfo">Property Info</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAppraisal">Appraisal</button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">

                        <!-- INFO -->
                        <div class="tab-pane fade show active" id="tabInfo">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Barangay</label>
                                    <input type="text" id="view_barangay" class="form-control" readonly>
                                </div>
                                <div class="col-md-8">
                                    <label>Boundaries</label>
                                    <input type="text" id="view_boundaries" class="form-control" readonly>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <label>Area</label>
                                    <input type="text" id="view_area" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- APPRAISAL -->
                        <div class="tab-pane fade" id="tabAppraisal">
                            <div class="mb-2">
                                <strong>Classification:</strong> 
                                <span id="view_classification"></span>
                            </div>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sub-class</th>
                                        <th>Unit Value</th>
                                        <th>Area</th>
                                        <th>Market Value</th>
                                        <th>Adjusted Value</th>
                                    </tr>
                                </thead>
                                <tbody id="appraisalTable"></tbody>
                            </table>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script>
let tdTimer;

// LOAD TABLE
function loadTD(page = 1) {
    const search = document.getElementById("tdSearch").value;

    const params = new URLSearchParams({
        search: search,
        page: page
    });

    fetch('td_table.php?' + params)
        .then(res => res.text())
        .then(html => {
            document.getElementById("tdTable").innerHTML = html;
        });
}

// SEARCH (DEBOUNCE)
document.getElementById("tdSearch").addEventListener("keyup", function () {
    clearTimeout(tdTimer);
    tdTimer = setTimeout(() => {
        loadTD(1);
    }, 300);
});

// RESET
document.getElementById("tdReset").addEventListener("click", () => {
    document.getElementById("tdSearch").value = '';
    loadTD(1);
});

// INITIAL LOAD
loadTD();

function viewProperty(id) {

    fetch('get_property.php?id=' + id)
    .then(res => res.json())
    .then(data => {

        // TOP
        document.getElementById('view_tdno').value = data.td_no;
        document.getElementById('view_arpno').value = data.arp_no;
        document.getElementById('view_pin').value = data.pin;

        // OWNER
        document.getElementById('view_owner').value = data.owner;
        document.getElementById('view_owner_address').value = data.address1;
        document.getElementById('view_admin').value = data.admin;
        document.getElementById('view_admin_address').value = data.address2;

        // INFO
        document.getElementById('view_barangay').value = data.barangay_name;
        document.getElementById('view_boundaries').value = data.boundaries;
        document.getElementById('view_area').value = data.area;

        // APPRAISAL
        document.getElementById('view_classification').innerText = data.classification;

        let html = '';
        data.appraisal.forEach(row => {
            html += `
                <tr>
                    <td>${row.sub_class}</td>
                    <td>${row.unit_value}</td>
                    <td>${row.area}</td>
                    <td>${row.market_value}</td>
                    <td>${row.adjusted_value}</td>
                </tr>
            `;
        });

        document.getElementById('appraisalTable').innerHTML = html;

        new bootstrap.Modal(document.getElementById('viewPropertyModal')).show();
    });
}
</script>

</body>
</html>