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

// Get all visitors
$storage_dir = "../storage/";
$visitors = [];
if (is_dir($storage_dir)) {
    $files = glob($storage_dir . "*.json");
    foreach ($files as $file) {
        if (basename($file) !== 'statics.json') {
            $data = json_decode(file_get_contents($file), true);
            if ($data) {
                $visitors[] = [
                    'ip' => str_replace('-', '.', basename($file, '.json')),
                    'data' => $data
                ];
            }
        }
    }
}

// Get stats
$statics_file = "../storage/statics.json";
$stats = json_decode(file_get_contents($statics_file), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klarna Admin - Main Panel</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
        .container { padding: 24px; max-width: 1400px; margin: 0 auto; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: #1a1a1a;
            padding: 24px;
            border-radius: 16px;
            text-align: center;
        }
        .stat-card h3 {
            font-size: 36px;
            color: #ffb3c7;
            margin-bottom: 8px;
        }
        .stat-card p {
            color: #615f6d;
            font-size: 14px;
        }
        .visitors-table {
            background: #1a1a1a;
            border-radius: 16px;
            overflow: hidden;
        }
        .visitors-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .visitors-table th {
            background: #2a2a2a;
            color: #ffb3c7;
            padding: 16px;
            text-align: left;
        }
        .visitors-table td {
            padding: 16px;
            border-bottom: 1px solid #333;
        }
        .visitors-table tr:hover { background: #222; }
        .status-online { color: #00a651; }
        .status-offline { color: #ff5b5b; }
        .btn-control {
            background: linear-gradient(135deg, #ffb3c7 0%, #ff8fab 100%);
            color: #0d0d0d;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
        }
        .btn-control:hover {
            color: #0d0d0d;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Klarna<span>.</span> Admin</div>
        <div class="nav-links">
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="login.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $stats['total_visit'] ?? 0; ?></h3>
                <p>Total Visits</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count($visitors); ?></h3>
                <p>Unique Visitors</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($visitors, fn($v) => strpos($v['data']['userStatus'] ?? '', 'Online') !== false)); ?></h3>
                <p>Currently Online</p>
            </div>
        </div>
        
        <h2 style="margin-bottom: 20px; color: #ffb3c7;"><i class="fas fa-users"></i> Visitors</h2>
        
        <div class="visitors-table">
            <table>
                <thead>
                    <tr>
                        <th>IP</th>
                        <th>Status</th>
                        <th>Current Page</th>
                        <th>Timestamp</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($visitors as $visitor): ?>
                    <tr>
                        <td><?php echo $visitor['ip']; ?></td>
                        <td class="<?php echo strpos($visitor['data']['userStatus'] ?? '', 'Online') !== false ? 'status-online' : 'status-offline'; ?>">
                            <?php echo strip_tags($visitor['data']['userStatus'] ?? 'Unknown'); ?>
                        </td>
                        <td><?php echo $visitor['data']['current_page'] ?? 'Unknown'; ?></td>
                        <td><?php echo $visitor['data']['timestamp'] ?? 'Unknown'; ?></td>
                        <td>
                            <a href="../../control-panel/panel.php?id_user=<?php echo $visitor['ip']; ?>" class="btn-control" target="_blank">
                                <i class="fas fa-gamepad"></i> Control
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        setTimeout(() => location.reload(), 5000);
    </script>
</body>
</html>
