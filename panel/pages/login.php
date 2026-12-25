<?php
error_reporting(0);
session_start();
include "../panel/setting/functions.php";
include "../panel/setting/config.php";

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    
    // Simple password check (change this to your desired password)
    if ($password === 'admin123') {
        $ip = get_client_ip();
        $jsonFilePath = "../panel/admin/admin.json";
        $json_data = file_get_contents($jsonFilePath);
        $admin_data = json_decode($json_data, true);
        
        if (!isset($admin_data['login_status'])) {
            $admin_data['login_status'] = [];
        }
        
        $admin_data['login_status'][] = [
            'ip' => $ip,
            'time' => date("H:i:s-m/d/Y")
        ];
        
        file_put_contents($jsonFilePath, json_encode($admin_data));
        
        // Redirect to main panel
        if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
            header("Location: " . $_GET['redirect']);
        } else {
            header("Location: ../pages/main_panel.php");
        }
        exit;
    } else {
        $error = "Password non valida";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klarna Admin - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #0d0d0d;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: #1a1a1a;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }
        .logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo h1 {
            font-size: 32px;
            font-weight: 700;
        }
        .logo h1 span {
            color: #ffb3c7;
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
        .error-message {
            background: rgba(255, 91, 91, 0.2);
            border: 1px solid #ff5b5b;
            color: #ff5b5b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>Klarna<span>.</span> Admin</h1>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Inserisci la password" required>
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-lock"></i> Accedi
            </button>
        </form>
    </div>
</body>
</html>
