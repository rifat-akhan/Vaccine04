<?php
header('Content-Type: application/json');

$regFile = __DIR__ . '/registrations.json';
$regs  = file_exists($regFile) ? json_decode(file_get_contents($regFile), true) : [];

// Inputs
$name  = $_POST['name'] ?? '';
$age   = $_POST['age'] ?? '';
$gender= $_POST['gender'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$center= $_POST['center'] ?? '';
$date  = $_POST['slot_date'] ?? '';

// Default slot (since we removed slot selection)
$time  = "09:00-10:00";

if (!$name || !$age || !$gender || !$email || !$phone || !$center || !$date) {
    echo json_encode(['status'=>'fail','message'=>'Missing fields']);
    exit;
}

// Save registration
$newId = count($regs) ? max(array_column($regs,'id'))+1 : 1;
$reg = [
    'id'=>$newId,'name'=>$name,'age'=>$age,'gender'=>$gender,
    'email'=>$email,'phone'=>$phone,'center'=>$center,
    'date'=>$date,'time'=>$time
];
$regs[] = $reg;
file_put_contents($regFile, json_encode($regs, JSON_PRETTY_PRINT));

echo json_encode([
    'status'=>'ok',
    'message'=>'Registration successful! Please download your Appointment Slip.',
    'receipt_url'=>"appointment_slip.php?id=".$newId
]);
