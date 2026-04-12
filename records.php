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
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDescription">Description</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAppraisal">Appraisal</button>
                    </li>
                    <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAssessment">Assessment</button>
                    </li>
                </ul>

                <div class="tab-content mt-3 border p-3 bg-white">
                    <!-- TAB 1: PROPERTY DESCRIPTION (DYNAMIC) -->
                    <div class="tab-pane fade show active" id="tabDescription">

                        <!-- LAND FIELDS -->
                        <div id="section_land" class="dynamic-section d-none">                            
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

                        <!-- BUILDING FIELDS -->
                        <div id="section_building" class="dynamic-section d-none">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Building Structure Details</h6>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label text-muted">No. of Storeys</label>
                                    <input type="text" id="view_bldg_storeys" class="form-control" readonly>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label text-muted">Roof Material</label>
                                    <input type="text" id="view_bldg_roof" class="form-control" readonly>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label text-muted">Floor Area (sqm)</label>
                                    <input type="text" id="view_bldg_area" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                    </div>
  

                    <!-- APPRAISAL -->
                    <div class="tab-pane fade" id="tabAppraisal">
                        <div class="mb-3">
                                <strong>Classification:</strong> 
                                <span id="view_classification" class="badge bg-secondary fs-6"></span>
                        </div>
                        <div class="table-responsive">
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

                    <div class="tab-pane fade" id="tabAssessment">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Actual Use</th>
                                        <th>Market Value</th>
                                        <th>Assessment Level</th>
                                        <th>Assessed Value</th>
                                    </tr>
                                </thead>
                                <tbody id="assessmentTable"></tbody>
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
        document.getElementById('view_admin_address').value = data.address2

        // ALWAYS RESET FIRST
        document.getElementById('section_land').classList.add('d-none');
        document.getElementById('section_building').classList.add('d-none');

        // SAFETY CHECK
        if (data.class_id) {

            // LAND
            if (data.class_id[1] === 'L') {
                document.getElementById('section_land').classList.remove('d-none');

                document.getElementById('view_barangay').value = data.brgy_name ?? '';
                document.getElementById('view_area').value = data.area ?? '';
                document.getElementById('view_ct_no').value = data.ct_no ?? '';
                document.getElementById('view_bound_north').value = data.north ?? '';
                document.getElementById('view_bound_east').value = data.east ?? '';
                document.getElementById('view_bound_south').value = data.south ?? '';
                document.getElementById('view_bound_west').value = data.west ?? '';
            }

            // BUILDING
            else if (data.class_id[1] === 'B') {
                document.getElementById('section_building').classList.remove('d-none');

                document.getElementById('view_bldg_storeys').value = data.building?.storeys ?? '';
                document.getElementById('view_bldg_roof').value = data.building?.roofMaterial ?? '';
                document.getElementById('view_bldg_area').value = data.building?.floorArea ?? '';
            }
        }

        let rpu_class = "";
        if (data.class_id[0] === "T"){
            if (data.class_id[2] === 'R'){
                rpu_class = "RESIDENTIAL";
            }
            else if (data.class_id[2] === 'A'){
                rpu_class = "AGRICULTURAL";
            }
            else if (data.class_id[2] === 'C'){
                rpu_class = "COMMERCIAL";
            }
            else if (data.class_id[2] === 'I'){
                rpu_class = "INDUSTRIAL";
            }
            else if (data.class_id[2] === 'M'){
                rpu_class = "MINERAL";
            }
            else if (data.class_id[2] === 'S'){
                rpu_class = "SPECIAL";
            }
        } else if (data.class_id[0] === "E"){
            if (data.class_id[2] === 'R'){
                rpu_class = "RELIGIOUS";90

                
            }
            else if (data.class_id[2] === 'G'){
                rpu_class = "GOVERNMENT";
            }
            else if (data.class_id[2] === 'E'){
                rpu_class = "EDUCATION";
            }
            else if (data.class_id[2] === 'S'){
                rpu_class = "SPECIAL";
            }
        }

        document.getElementById('view_classification').innerText = rpu_class;
        let html = '';
        data.appraisal.forEach(row => {
            html += `
                <tr>
                    <td>${row.sub_class}</td>
                    <td>₱${row.unit_value.toLocaleString()}</td>
                    <td>${row.sub_area}</td>
                    <td>₱${row.sub_mv.toLocaleString()}</td>
                </tr>
            `;
        });
        document.getElementById('appraisalTable').innerHTML = html;

        let assessmentHtml = '';
        data.assessment.forEach(row => {
                assessmentHtml += `<tr>
                    <td>${rpu_class}</td>
                    <td>₱${row.adj_market_value.toLocaleString()}</td>
                    <td>${row.ass_level*100}%</td>
                    <td><strong>₱${row.assessed_value.toLocaleString()}</strong></td>
                </tr>`;
            });
        document.getElementById('assessmentTable').innerHTML = assessmentHtml;        

        new bootstrap.Modal(document.getElementById('viewPropertyModal')).show();
    });
}

// INITIAL LOAD
loadTD();
</script>

</body>
</html>