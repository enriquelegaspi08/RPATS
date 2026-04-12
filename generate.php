<?php
session_start();
require 'config.php';
require_once('fpdf/fpdf.php');
require_once('fpdi/autoload.php');

use setasign\Fpdi\Fpdi;

// Access control
if (!isset($_SESSION['account_type']) || $_SESSION['account_type'] !== 'admin') {
    die("Access denied.");
}

// Get request data
if (!isset($_GET['id'])) {
    die("Missing request ID.");
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM document_requests WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    die("Request not found.");
}

// ✅ Update status to 'Approved' if not yet
if ($data['request_status'] !== 'Approved') {
    $update = $pdo->prepare("UPDATE document_requests SET request_status = 'Approved' WHERE id = ?");
    $update->execute([$id]);
}

// Load template PDF
$pdf = new Fpdi();
$pdf->AddPage();
$pdf->setSourceFile('request-forms/Certificate_Template.pdf'); // your letterhead
$templateId = $pdf->importPage(1);
$pdf->useTemplate($templateId, 0, 0, 210); // A4 size width

// Define fonts
$pdf->SetFont('Times', '', 12);
$pdf->SetTextColor(0, 0, 0);
$documentType = $data['document_type'];

switch ($documentType) {
    case 'Certificate of No Property':
        // Overlay text
        $pdf->SetFont('Times', '', 12);
        $pdf->SetXY(25, 65);
        $pdf->MultiCell(160, 7, "\n\nTO WHOM IT MAY CONCERN:\n\nThis is to certify, as per records of this office, that {$data['full_name']}, of {$data['barangay']}, Aroroy, Masbate is not a declared real property owner in the Municipality of Aroroy\n\nThis certification is issued upon the request of the herein interested party for the purpose of {$data['purpose']}.\n\nIssued this " . date("jS \of F Y") . " at Barangay Ambolong, Aroroy, Masbate.", 0, 'J');

        // Signature placeholder
        $pdf->SetFont('Times', 'B', 14);
        $pdf->SetXY(120, 165);
        $pdf->Cell(0, 10, "Engr. REX R. CODILLA", 0, 1, 'L');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetXY(130, 172);
        $pdf->Cell(0, 5, "Municipal Assessor", 0, 1, 'L');

        $pdf->SetFont('Times', '', 10);
        $pdf->SetXY(25, 180);
        $pdf->Cell(0, 5, "NOT VALID WITHOUT", 0, 1, 'L');
        $pdf->SetXY(31, 185);
        $pdf->Cell(0, 5, "OFFICIAL SEAL", 0, 1, 'L');
        $pdf->SetFont('Times', '', 10);
        $pdf->SetXY(25, 200);
        $pdf->Cell(0, 5, "PAID UNDER OR. NO.: {$data['or_no']}", 0, 1, 'L');
        $pdf->SetX(25, 203);
        $pdf->Cell(0, 5, "DATED: " . date("F j, Y") . "", 0, 1, 'L');


        // Output to browser
        $pdf->Output('I', 'Certificate_of_No Property.pdf');
        break;

    case 'Barangay Clearance':
        // Load template PDF
        $pdf = new Fpdi();
        $pdf->AddPage();
        $pdf->setSourceFile('request-forms/template_clearance.pdf'); // your letterhead
        $templateId = $pdf->importPage(1);
        $pdf->useTemplate($templateId, 0, 0, 210); // A4 size width

        // Overlay text — adjust positions as needed
        $pdf->SetXY(70, 42);
        $pdf->SetFont('Times', 'B', 14);
        $pdf->Cell(0, 10, 'BARANGAY CERTIFICATION', 0, 1, 'C');
        $pdf->SetFont('Times', '', 11);
        $pdf->SetXY(70, 40);
        $pdf->MultiCell(115, 5, "\n\n\nTO WHOM IT MAY CONCERN:\n\nThis certifies that upon verification from the records of this office, the person whose personal circumstances appears below is a BONA FIDE resident of this barangay;\n\n", 0, 'J');
        $pdf->SetXY(85, 83);
        $pdf->MultiCell(115, 5, "Name: {$data['full_name']}\nDate of Birth: {$data['date_of_birth']}\nSex: {$data['sex']}\nCitizenship: {$data['citizenship']}\nOccupation: {$data['occupation']}\nMother: {$data['mother']}\nFather: {$data['father']}\nName of Husband/Wife: {$data['spouse']}", 0, 'J');
        $pdf->SetXY(70, 115);
        $pdf->MultiCell(115, 5, "\n\nThis certifies further that he/she is one of the registered residents of this barangay as appearing in our Barangay register. This Certification is issued upon his/her request for any legal purpose/s it may serve him/her best.\nGiven this " . date("jS \of F Y") . " at Barangay Ambolong, Aroroy, Masbate.", 0, 'J');

        // Output to browser
        $pdf->Output('I', 'Barangay_Clearance.pdf');
        break;

    case 'Barangay Certification':
         // Overlay text — adjust positions as needed
        $pdf->SetXY(80, 50);
        $pdf->SetFont('Times', 'B', 14);
        $pdf->Cell(0, 10, 'CERTIFICATION', 0, 1, 'C');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetXY(80, 50);
        $pdf->MultiCell(115, 8, "\n\nTO WHOM IT MAY CONCERN:\n\nThis is to certify that {$data['full_name']}, {$data['civil_status']}, {$data['age']} years old, {$data['citizenship']} and a resident of {$data['zone']}, Barangay Ambolong, Aroroy, Masbate, that of my own personal knowledge a good moral character and a law-abiding citizen that she has no derogatory record on file in this office.\n\nThis certification is issued upon request of the herein interested party for whatever legal purpose/s it may serve his/her best.\nIssued this " . date("jS \of F Y") . " at the Productivity Enhancement Center Barangay Ambolong, Aroroy, Masbate. ", 0, 'J');

        // Signature placeholder
        $pdf->SetFont('Times', 'B', 14);
        $pdf->SetXY(80, 180);
        $pdf->Cell(0, 10, "ALDRIN P. CALO", 0, 1, 'L');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetX(80);
        $pdf->Cell(0, 5, "Punong Barangay", 0, 1, 'L');

        // Output to browser
        $pdf->Output('I', 'Barangay_Certification.pdf');
        break;

    case 'Certificate of Death':
         // Overlay text — adjust positions as needed
        $pdf->SetXY(70, 45);
        $pdf->SetFont('Times', 'B', 14);
        $pdf->Cell(0, 10, 'CERTIFICATE OF DEATH', 0, 1, 'C');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetXY(76, 45);
        $pdf->MultiCell(115, 5, "\n\n\nTO WHOM IT MAY CONCERN:\n\nWe certify that among others, the following facts appear in our Barangay Register, to wit;\n\n", 0, 'J');
        $pdf->SetXY(85, 83);
        $pdf->MultiCell(115, 5, "Name: {$data['full_name']}\nDate of Birth: {$data['date_of_birth']}\nAge: {$data['age']}\nPlace of Death: {$data['death_place']}\nCitizenship: {$data['citizenship']}\nMother: {$data['mother']}\nFather: {$data['father']}\nName of Husband/Wife: {$data['spouse']}", 0, 'J');
        $pdf->SetXY(76, 120);
        $pdf->MultiCell(115, 5, "\nWe certify further that above-name died on {$data['death_date']} at around {$data['death_time']}. \n\nGiven this " . date("jS \of F Y") . "upon request of the herein interested party for whatever legal purpose/s this may serve at Barangay Ambolong, Aroroy, Masbate.", 0, 'J');

        // Signature placeholder
        $pdf->SetFont('Times', 'B', 14);
        $pdf->SetXY(76, 160);
        $pdf->Cell(0, 10, "ALDRIN P. CALO", 0, 1, 'L');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetX(76);
        $pdf->Cell(0, 5, "Punong Barangay", 0, 1, 'L');

        // Output to browser
        $pdf->Output('I', 'Certificate_of_Death.pdf');
        break;

    case 'Barangay Identification':
        // Step 1: Get the resident_id from document_requests
        $residentId = $data['resident_id'];

        // Step 2: Get resident details from residents table
        $stmt = $pdo->prepare("SELECT * FROM residents WHERE resident_id = ?");
        $stmt->execute([$residentId]);
        $resident = $stmt->fetch();

        if (!$resident) {
            die("Resident data not found.");
        }

        // Step 3: Load template
        $pdf = new Fpdi();
        $pdf->AddPage();
        $pdf->setSourceFile('request-forms/template_id.pdf'); // make sure to prepare this template
        $templateId = $pdf->importPage(1);
        $pdf->useTemplate($templateId, 0, 0, 210);

        // Step 4: Add text
        $pdf->SetFont('Times', 'B', 14);
        $pdf->SetTextColor(0, 0, 0);

        $pdf->SetXY(46, 41.4);
        $pdf->Cell(0, 10, $resident['resident_id'], 0, 1);

         $pdf->SetFont('Times', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);

        $pdf->SetXY(125, 71);
        $pdf->Cell(0, 10, $resident['last_name'], 0, 1);

        $pdf->SetXY(125, 78);
        $pdf->Cell(0, 10, $resident['first_name'], 0, 1);

        $pdf->SetXY(125, 85);
        $pdf->Cell(0, 10, $resident['middle_name'], 0, 1);

        $pdf->SetXY(125, 92);
        $pdf->Cell(0, 10, $resident['birthdate'], 0, 1);

        $pdf->SetXY(125, 99);
        $pdf->Cell(0, 10, $resident['contact_number'], 0, 1);

        $pdf->SetXY(125, 106);
        $pdf->Cell(0, 10, $resident['zone'] . ", Ambolong, Aroroy", 0, 1);
        

        // Step 5: Add photo if available
        if (!empty($resident['photo']) && file_exists($resident['photo'])) {
            $pdf->Image($resident['photo'], 30, 54, 50, 51); // Adjust size/position
        }

        // Step 6: Signature / footer
        $pdf->SetXY(132, 176);
        $pdf->Cell(0, 10, "ALDRIN P. CALO", 0, 1, 'L');

        // Step 7: Output
        $pdf->Output('I', 'Barangay_ID.pdf');
        break;

    case 'Barangay Recommendation':
         // Overlay text — adjust positions as needed
        $pdf->SetXY(80, 50);
        $pdf->SetFont('Times', 'B', 14);
        $pdf->Cell(0, 10, 'CERTIFICATION', 0, 1, 'C');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetXY(80, 50);
        $pdf->MultiCell(115, 8, "\n\nTO WHOM IT MAY CONCERN:\n\nThis is to certify that {$data['full_name']}, {$data['civil_status']}, {$data['age']} years old, {$data['citizenship']} and a resident of {$data['zone']}, Barangay Ambolong, Aroroy, Masbate, that of my own personal knowledge a good moral character and a law-abiding citizen that she has no derogatory record on file in this office.\n\nThis certification is issued upon request of the herein interested party for whatever legal purpose/s it may serve his/her best.\nIssued this " . date("jS \of F Y") . " at the Productivity Enhancement Center Barangay Ambolong, Aroroy, Masbate. ", 0, 'J');

        // Signature placeholder
        $pdf->SetFont('Times', 'B', 14);
        $pdf->SetXY(80, 180);
        $pdf->Cell(0, 10, "ALDRIN P. CALO", 0, 1, 'L');
        $pdf->SetFont('Times', '', 12);
        $pdf->SetX(80);
        $pdf->Cell(0, 5, "Punong Barangay", 0, 1, 'L');

        // Output to browser
        $pdf->Output('I', 'Barangay_Certification.pdf');
        break;

    default:
        die("Unsupported document type.");
}
?>