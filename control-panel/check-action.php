<?php
@error_reporting(0);
@ini_set('display_errors', 0);
@session_start();

if (isset($_POST['step']) && $_POST['step'] == 'panel') {
    $id_vip = isset($_POST['id_vip']) ? $_POST['id_vip'] : '';
    $to = isset($_POST['to']) ? $_POST['to'] : '';
    
    $file_name = str_replace('.', '-', $id_vip);
    $jsonFilePath = "../panel/storage/{$file_name}.json";
    
    @mkdir("../panel/storage", 0777, true);
    
    if (!file_exists($jsonFilePath)) {
        $initial_data = array(
            "userStatus" => "<span class='online'>Online</span>",
            "id_user" => rand(10000, 99999),
            "current_page" => "Page Index",
            "user_ip" => $id_vip . " - ",
            "timestamp" => date("Y-m-d H:i:s"),
            "user_agent" => "DEVICE: Unknown",
            "token" => "",
            "data" => array("data_1" => "", "data_2" => "", "data_3" => "", "data_4" => ""),
            "redirect_user" => $to
        );
        @file_put_contents($jsonFilePath, json_encode($initial_data));
        $_SESSION['message_panel'] = "REDIRECT CONFIRMED: {$to} for {$id_vip}";
    } else {
        $json_data = @file_get_contents($jsonFilePath);
        $client_data = @json_decode($json_data, true);
        if (!is_array($client_data)) {
            $client_data = array();
        }
        $client_data['redirect_user'] = $to;
        @file_put_contents($jsonFilePath, json_encode($client_data));
        $_SESSION['message_panel'] = "REDIRECT CONFIRMED: {$to} for {$id_vip}";
    }
    
    header("Location: ./panel.php?id_user=$id_vip");
    exit;
}

header("Location: ../index.php");
exit;
?>
