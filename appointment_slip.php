<?php
require_once 'fpdf/fpdf.php';

$id = intval($_GET['id'] ?? 0);
$regFile = __DIR__ . '/registrations.json';

if (!file_exists($regFile)) die("No registrations found");
$regs = json_decode(file_get_contents($regFile), true);

$reg = null;
foreach ($regs as $r) {
    if ($r['id']===$id) { $reg=$r; break; }
}
if (!$reg) die("Invalid ID");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'COVID-19 Vaccine Appointment Slip',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Name:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['name'],0,1);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Age:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['age'],0,1);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Gender:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['gender'],0,1);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Email:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['email'],0,1);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Phone:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['phone'],0,1);

$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Center:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['center'],0,1);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Date:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['date'],0,1);

// Default slot shown
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Slot:',0,0); $pdf->SetFont('Arial','',12); $pdf->Cell(0,10,$reg['time'],0,1);

$pdf->Ln(15);
$pdf->SetFont('Arial','I',10);
$pdf->MultiCell(0,10,"Generated on: ".date("Y-m-d H:i:s")."\nPlease bring this Appointment Slip and a valid ID.");

$pdf->Output("D", "Appointment_Slip_{$reg['id']}.pdf");
