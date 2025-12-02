<?php
require_once 'mobil.php';

$mobil = new Mobil();
$data = $mobil->getAll();

header('Content-Type: application/json');

if($data) {
    $result = [];
    while($row = $data->fetch_assoc()) {
        $result[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $result]);
} else {
    echo json_encode(['success' => false, 'message' => 'Tidak ada data']);
}
?>