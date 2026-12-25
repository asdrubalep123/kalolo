<?php
error_reporting(0);

if(!isset($_GET['id_user']) OR empty($_GET['id_user'])){
    echo json_encode(['error' => 'INVALID REQUESTS']);
    exit;
}

$target = $_GET['id_user'];
$file_name = str_replace('.','-', $target);
$jsonFilePath = "../panel/storage/{$file_name}.json";

if (!file_exists($jsonFilePath)) {
    echo json_encode(['error' => 'FILE NOT FOUND']);
    exit;
}

$json_data = file_get_contents($jsonFilePath);
$user_data = json_decode($json_data, true);

$response = [
    'data_1' => $user_data['data']['data_1'] ?? '',
    'data_2' => $user_data['data']['data_2'] ?? '',
    'data_3' => $user_data['data']['data_3'] ?? '',
    'data_4' => $user_data['data']['data_4'] ?? ''
];

echo json_encode($response);
?>
