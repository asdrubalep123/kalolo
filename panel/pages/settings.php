<?php
error_reporting(0);
session_start();
include "../panel/setting/functions.php";
include "../panel/setting/config.php";

// Check authentication
$ip = get_client_ip();
$jsonFilePath = "../admin/admin.json";
$json_data = file_get_contents($jsonFilePath);
$user_data = json_decode($json_data, true);

$ip_found = false;
if ($ip === '127.0.0.1' || $ip === '::1') {
    $ip_found = true;
} else {
    foreach ($user_data['login_status'] ?? [] as $login) {
        if ($login['ip'] === $ip) {
            $ip_found = true;
            break;
        }
    }
}

if (!$ip_found) {
    header("Location: login.php");
    exit;
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_token = $_POST['token'] ?? '';
    $new_chatid = $_POST['chatid'] ?? '';
    
    // Update config.php
    $config_content = "<?php\ndefine('TOKEN', '$new_token');\ndefine('CHATID', '$new_chatid');\n?>";
    file_put_contents("../setting/config.php", $config_content);
    
    $success = "Settings updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klarna Admin - Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #0d0d0d;
            color: #fff;
            min-height: 100vh;
        }
        .header {
            background: #1a1a1a;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
        }
        .logo span { color: #ffb3c7; }
        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            padding: 10px 20px;
            background: #2a2a2a;
            border-radius: 8px;
            transition: background 0.2s;
        }
        .nav-links a:hover { background: #3a3a3a; }
        .container { padding: 24px; max-width: 600px; margin: 0 auto; }
        .settings-card {
            background: #1a1a1a;
            padding: 32px;
            border-radius: 16px;
        }
        .settings-card h2 {
            color: #ffb3c7;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #615f6d;
            font-size: 14px;
        }
        .form-group input {
            width: 100%;
            height: 56px;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 12px;
            padding: 0 16px;
            color: #fff;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            border-color: #ffb3c7;
        }
        .submit-btn {
            width: 100%;
            height: 56px;
            background: linear-gradient(135deg, #ffb3c7 0%, #ff8fab 100%);
            color: #0d0d0d;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        .success-message {
            background: rgba(0, 166, 81, 0.2);
            border: 1px solid #00a651;
            color: #00a651;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Klarna<span>.</span> Admin</div>
        <div class="nav-links">
            <a href="main_panel.php"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    
    <div class="container">
        <div class="settings-card">
            <h2><i class="fas fa-cog"></i> Settings</h2>
            
            <?php if (isset($success)): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="token">Telegram Bot Token</label>
                    <input type="text" id="token" name="token" value="<?php echo TOKEN; ?>" placeholder="Enter your bot token">
                </div>
                
                <div class="form-group">
                    <label for="chatid">Telegram Chat ID</label>
                    <input type="text" id="chatid" name="chatid" value="<?php echo CHATID; ?>" placeholder="Enter your chat ID">
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </form>
        </div>
    </div>
</body>
</html>
