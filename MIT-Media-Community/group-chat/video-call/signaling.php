<?php
$room = $_GET['room'] ?? json_decode(file_get_contents('php://input'), true)['room'] ?? 'default';
$file = __DIR__ . "/signal_$room.json";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    file_put_contents($file, json_encode($input['data']));
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($file)) {
        echo json_encode(['data' => json_decode(file_get_contents($file), true)]);
    } else {
        echo json_encode(['data' => null]);
    }
}
?>