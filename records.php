<?php
session_start();
require 'config.php';

if (!isset($_SESSION['account_type'])) {
    header("Location: index.php");
    exit;
}

$view = $_GET['view'] ?? 'td';

if (!isset($_GET['view'])) {
    header("Location: records.php?view=td");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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

    <!-- SEARCH -->
    <div class="row mb-3">
        <div class="col-md-8">
            <input type="text" id="tdSearch" class="form-control" placeholder="Search TD, ARP...">
        </div>
        <div class="col-md-4">
            <button class="btn btn-outline-secondary w-100" id="tdReset">Reset</button>
        </div>
    </div>

    <!-- TABLE -->
    <div id="tdTable"></div>

</div>

<!-- ================= VIEW PROPERTY MODAL ================= -->
<div class="modal fade" id="viewPropertyModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Property Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- TOP -->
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
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1">Description</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab2">Appraisal</button>
                    </li>
                </ul>

                <div class="tab-content mt-3">

                    <!-- DESCRIPTION -->
                    <div id="section_land" class="tab-pane fade show active" id="tab1">
                                <h6 class="text-success border-bottom pb-2 mb-3">Land Boundaries & Details</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label text-muted">Barangay</label>
                                        <input type="text" id="view_barangay" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label text-muted">Total Area (sqm)</label>
                                        <input type="text" id="view_area" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label text-muted">Title No.</label>
                                        <input type="text" id="view_ct_no" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <label class="form-label text-muted">North Boundary</label>
                                        <input type="text" id="view_bound_north" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label text-muted">East Boundary</label>
                                        <input type="text" id="view_bound_east" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label text-muted">South Boundary</label>
                                        <input type="text" id="view_bound_south" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label text-muted">West Boundary</label>
                                        <input type="text" id="view_bound_west" class="form-control" readonly>
                                    </div>
                                </div>
                            </div>

                    <!-- APPRAISAL -->
                    <div class="tab-pane fade" id="tab2">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sub Class</th>
                                    <th>Unit Value</th>
                                    <th>Area</th>
                                    <th>Market Value</th>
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

<script src="js/bootstrap.bundle.min.js"></script>

<script>
let timer;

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

// SEARCH
document.getElementById("tdSearch").addEventListener("keyup", function () {
    clearTimeout(timer);
    timer = setTimeout(() => loadTD(1), 300);
});

// RESET
document.getElementById("tdReset").addEventListener("click", () => {
    document.getElementById("tdSearch").value = '';
    loadTD(1);
});

// VIEW PROPERTY
function viewProperty(id) {
    fetch('get_property.php?id=' + id)
    .then(res => res.json())
    .then(data => {

        document.getElementById('view_tdno').value = data.td_no;
        document.getElementById('view_arpno').value = data.arp_no;
        document.getElementById('view_pin').value = data.pin;

        document.getElementById('view_owner').value = data.owner;
        document.getElementById('view_owner_address').value = data.address1;
        document.getElementById('view_admin').value = data.admin;
        document.getElementById('view_admin_address').value = data.address2;

        document.getElementById('view_barangay').value = data.brgy_name;
        document.getElementById('view_area').value = data.area;
        document.getElementById('view_ct_no').value = data.ct_no;
        document.getElementById('view_bound_north').value = data.north;
        document.getElementById('view_bound_east').value = data.east;
        document.getElementById('view_bound_south').value = data.south;
        document.getElementById('view_bound_west').value = data.west;

        let html = '';
        data.appraisal.forEach(row => {
            html += `
                <tr>
                    <td>${row.sub_class}</td>
                    <td>${row.unit_value}</td>
                    <td>${row.area}</td>
                    <td>${row.market_value}</td>
                </tr>
            `;
        });

        document.getElementById('appraisalTable').innerHTML = html;

        new bootstrap.Modal(document.getElementById('viewPropertyModal')).show();
    });
}

// INITIAL LOAD
loadTD();
</script>

</body>
</html>