<?php
session_start();
require 'config.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Fetch all document requests
$stmt = $pdo->query("SELECT id, full_name, document_type, or_no, date_requested, request_status FROM document_requests ORDER BY date_requested DESC");
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Requests</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        th, td {
            min-width: 120px;
        }

        .table td, .table th {
            vertical-align: middle;
        }
    </style>

</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-5">
        <h2 class="mb-4 text-center">Document Requests</h2>

        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th class="text-nowrap">Date Requested</th>
                        <th class="text-nowrap">Full Name</th>
                        <th class="text-nowrap">Document Type</th>
                        <th class="text-nowrap">OR No.</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($requests) > 0): ?>
                        <?php foreach ($requests as $row): ?>
                            <tr>
                                <td><?= date("M d, Y h:i A", strtotime($row['date_requested'])) ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['document_type']) ?></td>
                                <td><?= htmlspecialchars($row['or_no']) ?></td>
                                <td>
                                    <?php
                                    $status = $row['request_status'];
                                    $badgeClass = match($status) {
                                        'Approved' => 'bg-success',
                                        'Rejected' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                                </td>
                                <td>
                                    <!-- View Details Button triggers modal -->
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id'] ?>">
                                        View Details
                                    </button>
                                    <a href="generate.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">
                                        Generate
                                    </a>
                                </td>
                            </tr>

                            <!-- Modal for Viewing Full Request Details -->
                            <div class="modal fade" id="modal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg">
                                    <div class="modal-content">
                                        <?php
                                        // Fetch full details for this row
                                        $detailStmt = $pdo->prepare("SELECT * FROM document_requests WHERE id = ?");
                                        $detailStmt->execute([$row['id']]);
                                        $details = $detailStmt->fetch(PDO::FETCH_ASSOC);
                                        ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?= htmlspecialchars($details['document_type']) ?> - Request Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <?php foreach ($details as $field => $value): ?>
                                                    <?php
                                                    // Skip unneeded internal fields
                                                    if (in_array($field, ['id', 'user_id', 'date_requested'])) continue;
                                                    // Format field names nicely
                                                    $label = ucwords(str_replace('_', ' ', $field));
                                                    ?>
                                                    <div class="col-md-6">
                                                        <label class="form-label"><strong><?= $label ?>:</strong></label>
                                                        <div class="border rounded p-2 bg-light"><?= htmlspecialchars($value ?? '-') ?></div>
                                                    </div>
                                                <?php endforeach; ?>
                                                <div class="col-12">
                                                    <label class="form-label"><strong>Date Submitted:</strong></label>
                                                    <div class="border rounded p-2 bg-light"><?= date("M d, Y h:i A", strtotime($details['date_requested'])) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="generate.php?id=<?= $details['id'] ?>" class="btn btn-success">Generate Document</a>
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No requests found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>