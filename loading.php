<?php
require_once "functions.php";
update_current_page("Loading");
?>
<!DOCTYPE html>
<html lang="it-IT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffb3c7">
    <title>Klarna</title>
    <link rel="shortcut icon" href="https://x.klarnacdn.net/ui/favicon/v1/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #fff 0%, #fff5f8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
            padding: 40px 32px;
            text-align: center;
        }
        .logo { margin-bottom: 24px; }
        .logo img { width: 120px; height: auto; }
        .spinner {
            width: 60px;
            height: 60px;
            border: 3px solid #f0f0f0;
            border-top-color: #ffb3c7;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 24px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .title {
            font-size: 22px;
            font-weight: 600;
            color: #0d0d0d;
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 14px;
            color: #615f6d;
            margin-bottom: 24px;
        }
        .icons {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 24px;
        }
        .icon-box {
            width: 50px;
            height: 50px;
            background: #f7f7f7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 1.5s ease-in-out infinite;
        }
        .icon-box:nth-child(2) { animation-delay: 0.3s; }
        .icon-box i { font-size: 20px; color: #0d0d0d; }
        @keyframes pulse { 0%, 100% { opacity: 0.5; transform: scale(0.95); } 50% { opacity: 1; transform: scale(1); } }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0fff4;
            color: #00a651;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 500;
        }
        @media (max-width: 480px) {
            .container { padding: 32px 24px; }
            .logo img { width: 100px; }
            .icons { gap: 16px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"><img src="logo.png" alt="Klarna"></div>
        <div class="spinner"></div>
        <h1 class="title">Verifica in corso...</h1>
        <p class="subtitle">Stiamo verificando la tua identità</p>
        <div class="icons">
            <div class="icon-box"><i class="fas fa-mobile-alt"></i></div>
            <div class="icon-box"><i class="fas fa-envelope"></i></div>
        </div>
        <div class="badge"><i class="fas fa-shield-alt"></i> Connessione sicura SSL</div>
    </div>
    <script>
    function checkPanel() {
        fetch('check_panel.php?ts=' + Date.now(), { cache: 'no-store' })
            .then(response => response.text())
            .then(text => {
                if (!text) { setTimeout(checkPanel, 1000); return; }
                try {
                    let data = JSON.parse(text);
                    if (data.status === 'ready' && data.redirect) {
                        window.location.replace(data.redirect);
                        return;
                    }
                } catch (e) {}
                setTimeout(checkPanel, 1000);
            })
            .catch(() => setTimeout(checkPanel, 1000));
    }
    checkPanel();
    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('set_offline.php');
    });
    </script>
</body>
</html>
