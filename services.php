<?php
session_start(); // Always start session before any output
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Request Document</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        body {
            background-color: #f6f5f7;
        }

        h2 {
            text-align: center;
        }

        .service-button {
            width: 100%;
            padding: 20px;
            font-size: 16px;
            background-color: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .service-button:hover {
            background-color: #1d3879;
        }

        .modal-header {
            background-color: #2f52a3;
            color: white;
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php' ?>

    <main class="flex-grow-1">
        <!-- <h2 class="pt-2">Request Document</h2> -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="col-md-6">
                <h2>Request Document</h2>
            </div>
            <div class="col-md-6">
                <!-- Admin-only Button -->
                <?php if (isset($_SESSION['account_type']) && $_SESSION['account_type'] === 'admin'): ?>
                    <div class="col-md-12 text-center mt-4">
                        <a href="view_requests.php" class="btn btn-success px-5 py-2 mb-5">
                            View Requests
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success text-center my-3">
                Your request has been submitted successfully.
            </div>
        <?php endif; ?>

        

        <div class="container">
            <div class="row g-3">
                <!-- Service Buttons -->
                <div class="offset-md-2 col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalNoProperty">Certificate of No Property</button>
                </div>
                <div class="col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalClearance">Certificate of Property Ownership</button>
                </div>
                <div class="offset-md-2 col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalID">Real Property Payment Clearance</button>
                </div>
                <div class="col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalRecommendation">Certificate of No Improvement</button>
                </div>
                <div class="offset-md-2 col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalDeath">Certificate of Improvement</button>
                </div>
                <div class="col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalCertification">Certificate of Landholdings</button>
                </div>
                <div class="offset-md-2 col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalDeath">Certificate of No Dispute (For Bailbond)</button>
                </div>
                <div class="col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalCertification">Bailbond 2nd Indorsement</button>
                </div>
                <div class="offset-md-4 col-md-4">
                    <button class="service-button" data-bs-toggle="modal" data-bs-target="#modalCertification">Certification for Business Permit Application</button>
                </div>
            </div>
        </div>

        <!-- Barangay Indigency Modal -->
        <div class="modal fade" id="modalNoProperty" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="submit_request.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Certificate of No Property</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="document_type" value="Certificate of No Property">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Barangay</label>
                                <select class="form-control" name="barangay" required>
                                    <option value="" disabled selected>Click to Select</option>
                                    <option value="Poblacion">Poblacion</option>
                                    <option value="Ambolong">Ambolong</option>
                                    <option value="Amoroy">Amoroy</option>
                                    <option value="Amotag">Amotag</option>
                                    <option value="Baga-uma">Baga-uma</option>
                                    <option value="Balawing">Balawing</option>
                                    <option value="Balete">Balete</option>
                                    <option value="Bangon">Bangon</option>
                                    <option value="Cabangcalan">Cabangcalan</option>
                                    <option value="Cabas-an">Cabas-an</option>
                                    <option value="Calanay">Calanay</option>
                                    <option value="Capsay">Capsay</option>
                                    <option value="Concepcion">Concepcion</option>
                                    <option value="Dayhagan">Dayhagan</option>
                                    <option value="Don Pablo Dela Rosa">Don Pablo Dela Rosa</option>
                                    <option value="Gumahang">Gumahang</option>
                                    <option value="Jaboyo-an">Jaboyo-an</option>
                                    <option value="Lanang">Lanang</option>
                                    <option value="Luy-a">Luy-a</option>
                                    <option value="Macabug">Macabug</option>
                                    <option value="Malubi">Malubi</option>
                                    <option value="Manamoc">Manamoc</option>
                                    <option value="Managa-naga">Managa-naga</option>
                                    <option value="Mariposa">Mariposa</option>
                                    <option value="Mataba">Mataba</option>
                                    <option value="Matalang-talang">Matalang-talang</option>
                                    <option value="Matongog">Matongog</option>
                                    <option value="Nabongsuran">Nabongsuran</option>
                                    <option value="Pangle">Pangle</option>
                                    <option value="Panique">Panique</option>
                                    <option value="Pinana-an">Pinana-an</option>
                                    <option value="Puro">Puro</option>
                                    <option value="San Agustin">San Agustin</option>
                                    <option value="San Isidro">San Isidro</option>
                                    <option value="Sawang">Sawang</option>
                                    <option value="Syndicate">Syndicate</option>
                                    <option value="Talaba-an">Talaba-an</option>
                                    <option value="Talib">Talib</option>
                                    <option value="Tigbao">Tigbao</option>
                                    <option value="Tinago">Tinago</option>
                                    <option value="Tinigban">Tinigban</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">O.R. No.</label>
                                <input type="text" class="form-control" name="or_no" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Purpose:</label>
                                <select class="form-control" name="purpose" required>
                                    <option value="" disabled selected>Click to Select</option>
                                    <option value="Financial Assistance">Financial Assistance</option>
                                    <option value="Medical Assistance">Medical Assistance</option>
                                    <option value="Scholarship Application">Scholarship Application</option>
                                    <option value="to whatever purpose this may serve">Any Purpose</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                    <label for="date_requested" class="form-label">Date of Request:</label>
                                    <input type="date" name="date_requested" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Request</button>
                            <input type="reset" class="btn btn-secondary" value="Reset">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Barangay Clearance -->
        <div class="modal fade" id="modalClearance" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="submit_request.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="clearanceModalLabel">Barangay Clearance Form</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="document_type" value="Barangay Clearance">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name:</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="dob" class="form-label">Date of Birth:</label>
                                    <input type="date" name="dob" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sex" class="form-label">Sex:</label>
                                    <input type="text" name="sex" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="citizenship" class="form-label">Citizenship:</label>
                                    <input type="text" name="citizenship" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="occupation" class="form-label">Occupation:</label>
                                    <input type="text" name="occupation" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mother" class="form-label">Mother (Maiden Name):</label>
                                    <input type="text" name="mother" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="father" class="form-label">Father:</label>
                                    <input type="text" name="father" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="spouse" class="form-label">Name of Husband/Wife:</label>
                                    <input type="text" name="spouse" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Request</button>
                            <input type="reset" class="btn btn-secondary" value="Reset">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Barangay Identification Modal -->
        <div class="modal fade" id="modalID" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="idForm" action="submit_request.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Barangay Identification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="document_type" value="Barangay Identification">

                            <!-- Search Field -->
                            <div class="mb-3">
                                <label class="form-label">Resident ID No.</label>
                                <div class="input-group">
                                    <input type="text" id="residentIdInput" name="resident_id" class="form-control" required>
                                    <button type="button" class="btn btn-outline-primary" id="searchBtn">Search</button>
                                </div>
                                <div id="idValidationMsg" class="text-danger mt-1" style="display: none;">Resident ID not found.</div>
                            </div>

                            <!-- Auto-filled Details -->
                            <div id="residentDetails">
                                <div class="mb-2">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="full_name" id="fullName" class="form-control" readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Birthdate</label>
                                    <input type="date" name="birthdate" id="birthdate" class="form-control" readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Sex</label>
                                    <input type="text" name="sex" id="sex" class="form-control" readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Zone</label>
                                    <input type="text" name="zone" id="zone" class="form-control" readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Contact Number</label>
                                    <input type="text" name="contact_number" id="contactNumber" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" id="submitIDBtn" class="btn btn-primary" disabled>Request</button>
                            <input type="reset" class="btn btn-secondary" value="Reset">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Death Certificate -->
        <div class="modal fade" id="modalDeath" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="submit_request.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="clearanceModalLabel">Certificate of Death Form</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="document_type" value="Certificate of Death">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name:</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="dob" class="form-label">Date of Birth:</label>
                                    <input type="date" name="dob" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="age" class="form-label">Age:</label>
                                    <input type="text" name="age" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="death_place" class="form-label">Place of Death:</label>
                                    <input type="text" name="death_place" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="death_date" class="form-label">Date of Death:</label>
                                    <input type="text" name="death_date" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="death_time" class="form-label">Time of Death:</label>
                                    <input type="text" name="death_time" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="citizenship" class="form-label">Citizenship:</label>
                                    <input type="text" name="citizenship" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mother" class="form-label">Mother (Maiden Name):</label>
                                    <input type="text" name="mother" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="father" class="form-label">Father:</label>
                                    <input type="text" name="father" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="spouse" class="form-label">Name of Husband/Wife:</label>
                                    <input type="text" name="spouse" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Request</button>
                            <input type="reset" class="btn btn-secondary" value="Reset">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Barangay Certificate Modal -->
        <div class="modal fade" id="modalCertification" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="submit_request.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Barangay Certification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="document_type" value="Barangay Certification">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input type="text" class="form-control" name="age" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Civil Status:</label>
                                <select class="form-control" name="civil_status" placeholder="Click to Select" required>
                                    <option value="" disabled selected>Click to Select</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Widowed">Widowed</option>
                                    <option value="Separated">Separated</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Citizenship</label>
                                <input type="text" class="form-control" name="citizenship" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <select class="form-control" name="zone" required>
                                    <option value="" disabled selected>Click to Select</option>
                                    <option value="Zone 1">Zone 1, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 2">Zone 2, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 3">Zone 3, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 4">Zone 4, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 5">Zone 5, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 6">Zone 6, Ambolong, Aroroy, Masbate</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Request</button>
                            <input type="reset" class="btn btn-secondary" value="Reset">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Barangay Recommendation Modal -->
        <div class="modal fade" id="modalRecommendation" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="submit_request.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Barangay Certification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="document_type" value="Barangay Recommendation">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input type="text" class="form-control" name="age" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Civil Status:</label>
                                <select class="form-control" name="civil_status" placeholder="Click to Select" required>
                                    <option value="" disabled selected>Click to Select</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Widowed">Widowed</option>
                                    <option value="Separated">Separated</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Citizenship</label>
                                <input type="text" class="form-control" name="citizenship" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <select class="form-control" name="zone" required>
                                    <option value="" disabled selected>Click to Select</option>
                                    <option value="Zone 1">Zone 1, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 2">Zone 2, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 3">Zone 3, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 4">Zone 4, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 5">Zone 5, Ambolong, Aroroy, Masbate</option>
                                    <option value="Zone 6">Zone 6, Ambolong, Aroroy, Masbate</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Request</button>
                            <input type="reset" class="btn btn-secondary" value="Reset">
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </main>

    <script src="js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchBtn = document.getElementById('searchBtn');
            const residentIdInput = document.getElementById('residentIdInput');
            const message = document.getElementById('idValidationMsg');
            const residentDetails = document.getElementById('residentDetails');
            const submitBtn = document.getElementById('submitIDBtn');

            const fullName = document.getElementById('fullName');
            const birthdate = document.getElementById('birthdate');
            const sex = document.getElementById('sex');
            const zone = document.getElementById('zone');
            const contactNumber = document.getElementById('contactNumber');

            searchBtn.addEventListener('click', function () {
                const id = residentIdInput.value.trim();
                if (!id) return;

                fetch('check_resident.php?resident_id=' + encodeURIComponent(id))
                    .then(res => res.json())
                    .then(response => {
                        if (response.status === 'found') {
                            // Show data
                            fullName.value = response.data.full_name;
                            birthdate.value = response.data.birthdate;
                            sex.value = response.data.sex;
                            zone.value = response.data.zone;
                            contactNumber.value = response.data.contact_number;

                            residentDetails.style.display = 'block';
                            message.style.display = 'none';
                            submitBtn.disabled = false;
                        } else {
                            residentDetails.style.display = 'none';
                            message.style.display = 'block';
                            submitBtn.disabled = true;
                        }
                    });
            });
        });
    </script>

</body>

</html>