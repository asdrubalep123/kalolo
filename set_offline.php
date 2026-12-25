<?php
@session_start();
@error_reporting(0);
@ini_set('display_errors', 0);

function get_client_ip() {
    if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    if($ip == '::1') $ip = '127.0.0.1';
    return $ip;
}

$ip = get_client_ip();
$ip_file = str_replace(".", "-", $ip);
$infoFilePath = "panel/storage/{$ip_file}.json";

if (file_exists($infoFilePath)) {
    $json_data = @file_get_contents($infoFilePath);
    $data = @json_decode($json_data, true);
    if($data) {
        $data['userStatus'] = "<span class='offline'>Offline</span>";
        $data['timestamp'] = date("Y-m-d H:i:s");
        @file_put_contents($infoFilePath, json_encode($data));
    }
}

echo json_encode(array('status' => 'ok'));
?>
