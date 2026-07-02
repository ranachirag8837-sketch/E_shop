<?php
session_start();
include 'db_connect.php';
require_once('tcpdf/tcpdf.php');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}
$user_id = intval($_SESSION['user_id']);

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if (!$name || !$email || !$phone || !$address) {
    die("Missing customer information.");
}

// Fetch cart items
$sql = "SELECT c.product_id, p.name, p.price, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    die("Cart is empty.");
}

$products = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $products[] = [
        'name'     => $row['name'],
        'price'    => $row['price'],
        'quantity' => $row['quantity'],
        'subtotal' => $subtotal
    ];
    $total += $subtotal;
}
$stmt->close();

$grandTotal = $total;

// Create PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('Electronic Shop');
$pdf->SetAuthor('Electronic Shop');
$pdf->SetTitle('Invoice');
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

// Define colors
$red       = [192, 57, 43];
$black     = [40, 40, 40];
$darkGray  = [70, 70, 70];

// --- Header Section ---
if (file_exists('logo.png')) {
    $pdf->Image('logo.png', 15, 15, 40);
}
$pdf->SetXY(15, 20);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->SetTextColor(...$black);
$pdf->Cell(50, 6, "ELECTRONIC SHOP", 0, 1);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(...$darkGray);
$pdf->Cell(50, 6, "www.ElectronicShop.com", 0, 1);

// --- Invoice Bar ---
$pdf->Ln(10);
$pdf->SetFillColor(...$red);
$pdf->Rect(15, $pdf->GetY(), 180, 10, 'F');
$pdf->SetFont('helvetica', 'B', 20);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY(15, $pdf->GetY());
$pdf->Cell(180, 10, "INVOICE", 0, 1, 'R');

// --- Bill To ---
$pdf->Ln(5);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(...$red);
$pdf->Cell(70, 6, "INVOICE TO:", 0, 0);
$pdf->SetXY(15, $pdf->GetY() + 6);
$pdf->SetFont('helvetica', '', 11);
$pdf->SetTextColor(...$black);
$pdf->MultiCell(70, 5, "$name\n$address\nEmail: $email\nPh: $phone", 0, 'L');

// --- Invoice Meta Info ---
$pdf->SetXY(120, $pdf->GetY() - 25);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(...$black);
$pdf->Cell(75, 6, "Invoice #: INV" . time(), 0, 1, 'R');
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(...$darkGray);
$pdf->Cell(190, 6, "Date: " . date("d-m-Y"), 0, 1, 'R');

// --- Items Table ---
$pdf->Ln(20);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetFillColor(...$black);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(10, 8, "ID", 1, 0, 'C', 1);
$pdf->Cell(100, 8, "ITEMS", 1, 0, 'C', 1);
$pdf->Cell(30, 8, "UNIT PRICE", 1, 0, 'C', 1);
$pdf->Cell(15, 8, "QTY", 1, 0, 'C', 1);
$pdf->SetFillColor(...$red);
$pdf->Cell(35, 8, "TOTAL", 1, 1, 'C', 1);

// Product Rows
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(...$black);
$index = 1;
foreach ($products as $p) {
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetX(15);
    $pdf->Cell(10, 8, $index++, 1, 0, 'C', 1);
    $pdf->Cell(100, 8, $p['name'], 1, 0, 'L', 1);
    $pdf->Cell(30, 8, "Rs." . number_format($p['price'], 2), 1, 0, 'R', 1);
    $pdf->Cell(15, 8, $p['quantity'], 1, 0, 'C', 1);
    $pdf->Cell(35, 8, "Rs." . number_format($p['subtotal'], 2), 1, 1, 'R', 1);
}

// --- Grand Total ---
$pdf->Ln(2);
$pdf->SetX(15 + 130);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetFillColor(...$black);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(30, 10, "GRAND TOTAL", 1, 0, 'C', 1);
$pdf->SetFillColor(...$red);
$pdf->Cell(30, 10, "Rs." . number_format($grandTotal, 2), 1, 1, 'C', 1);

// --- Payment Info ---
$pdf->Ln(10);
$pdf->SetX(15);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(...$black);
$pdf->Cell(80, 6, "PAYMENT CRITERIA", 0, 1);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(...$darkGray);
$pdf->Cell(80, 5, "50% Advance, 50% After completion", 0, 1);

$pdf->Ln(5);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(...$black);
$pdf->Cell(80, 6, "PAYMENT METHOD", 0, 1);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(...$darkGray);
$pdf->MultiCell(80, 5, "Paypal: ElectronicShop@paypal.com\nWe accept: Visa | American Express\nWe accept cheque payments", 0, 'L');

// --- Signature ---
$pdf->SetXY(120, $pdf->GetY() - 40);
$pdf->SetFont('helvetica', '', 20);
$pdf->SetTextColor(...$darkGray);
$pdf->Cell(75, 15, "ELECTRONIC SHOP", 0, 1, 'R');
$pdf->Line(120, $pdf->GetY(), 195, $pdf->GetY());
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(...$black);
$pdf->Cell(190, 5, "ELECTRONIC SHOP", 0, 1, 'R');
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(...$darkGray);
$pdf->Cell(190, 4, "ACCOUNT DIRECTOR", 0, 1, 'R');

// Output the PDF
$pdf->Output('invoice.pdf', 'I');
exit;
?>
