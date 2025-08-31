<?php
header('Content-Type: application/json');

$center = $_POST['center'] ?? '';
$date   = $_POST['slot_date'] ?? '';
if (!$center || !$date) {
    echo json_encode(['status'=>'fail','message'=>'Missing params']);
    exit;
}

// Slot file
$slotsFile = __DIR__ . '/slots.json';
$slots = file_exists($slotsFile) ? json_decode(file_get_contents($slotsFile), true) : [];

// Define default times
$defaultTimes = ['09:00-10:00','10:00-11:00','11:00-12:00','14:00-15:00'];
$capacity = 10;

// Auto-create slots if not existing
$foundAny = false;
foreach ($slots as $s) {
    if ($s['center']===$center && $s['date']===$date) {
        $foundAny = true; break;
    }
}
if (!$foundAny) {
    foreach ($defaultTimes as $time) {
        $slots[] = ['center'=>$center,'date'=>$date,'time'=>$time,'capacity'=>$capacity,'booked'=>0];
    }
    file_put_contents($slotsFile, json_encode($slots, JSON_PRETTY_PRINT));
}

// Filter for this center & date
$result = [];
foreach ($slots as $s) {
    if ($s['center']===$center && $s['date']===$date) {
        $result[] = [
            'slot_time'=>$s['time'],
            'remaining'=>$s['capacity'] - $s['booked']
        ];
    }
}

echo json_encode(['status'=>'ok','slots'=>$result]);
