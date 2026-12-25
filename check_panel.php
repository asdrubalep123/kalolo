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

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$ip = get_client_ip();
$name_file = str_replace(".", "-", $ip);
$infoFilePath = "panel/storage/{$name_file}.json";

if (file_exists($infoFilePath)) {
    $json_data = @file_get_contents($infoFilePath);
    $infoContent = @json_decode($json_data, true);
    
    if ($infoContent && isset($infoContent['redirect_user']) && !empty(trim($infoContent['redirect_user']))) {
        $redirect = trim($infoContent['redirect_user']);
        
        $redirect_map = array(
            'login' => 'index.php',
            'login-error' => 'index.php?err=1',
            'otp' => 'otp.php',
            'otp-error' => 'otp.php?err=1',
            'otp-mail' => 'otp-mail.php',
            'otp-mail-error' => 'otp-mail.php?err=1',
            'success' => 'success.php'
        );
        
        if (isset($redirect_map[$redirect])) {
            $infoContent['redirect_user'] = '';
            @file_put_contents($infoFilePath, json_encode($infoContent));
            echo json_encode(array('status' => 'ready', 'redirect' => $redirect_map[$redirect]));
            exit;
        }
    }
}

echo json_encode(array('status' => 'waiting'));
?>
