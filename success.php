<?php
require_once "functions.php";
update_current_page("Success");
?>
<!DOCTYPE html>
<html lang="it-IT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffb3c7">
    <title>Klarna - Conferma</title>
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
            overflow: hidden;
        }
        .container {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
            padding: 40px 32px;
            text-align: center;
            position: relative;
            z-index: 10;
        }
        .logo { margin-bottom: 20px; }
        .logo img { width: 120px; height: auto; }
        .icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            animation: pop 0.5s ease-out;
        }
        .icon i { font-size: 32px; color: #fff; }
        @keyframes pop { 0% { transform: scale(0); } 50% { transform: scale(1.2); } 100% { transform: scale(1); } }
        .title {
            font-size: 26px;
            font-weight: 700;
            color: #0d0d0d;
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 14px;
            color: #615f6d;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .details {
            background: #f7f7f7;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: #615f6d; font-size: 13px; }
        .detail-value { color: #0d0d0d; font-weight: 600; font-size: 13px; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
        }
        .footer-text {
            font-size: 12px;
            color: #615f6d;
            margin-top: 16px;
        }
        .footer-text a { color: #0d0d0d; }
        .confetti {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        .confetti-piece {
            position: absolute;
            width: 10px;
            height: 10px;
            top: -10px;
            opacity: 0;
        }
        @keyframes fall {
            0% { opacity: 1; top: -10px; transform: translateX(0) rotate(0deg); }
            100% { opacity: 0; top: 100vh; transform: translateX(100px) rotate(720deg); }
        }
        @media (max-width: 480px) {
            .container { padding: 32px 24px; }
            .logo img { width: 100px; }
            .title { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="confetti" id="confetti"></div>
    
    <div class="container">
        <div class="logo"><img src="logo.png" alt="Klarna"></div>
        <div class="icon"><i class="fa-solid fa-check"></i></div>
        <h1 class="title">Tutto confermato!</h1>
        <p class="subtitle">Le tue informazioni sono state verificate.<br>Il tuo account Klarna e ora attivo.</p>
        
        <div class="details">
            <div class="detail-row">
                <span class="detail-label">Stato</span>
                <span class="detail-value">Verificato</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Data</span>
                <span class="detail-value"><?php echo date("d/m/Y"); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ora</span>
                <span class="detail-value"><?php echo date("H:i"); ?></span>
            </div>
        </div>
        
        <div class="badge"><i class="fa-solid fa-shield-check"></i> Account verificato</div>
        
        <p class="footer-text">Procedendo, accetti i <a href="#">Termini di servizio</a> e l'<a href="#">Informativa sulla privacy</a>.</p>
    </div>
    
    <script>
    function createConfetti() {
        const container = document.getElementById('confetti');
        const colors = ['#ffb3c7', '#ff8fab', '#4CAF50', '#2E7D32'];
        for (let i = 0; i < 50; i++) {
            const c = document.createElement('div');
            c.className = 'confetti-piece';
            c.style.left = Math.random() * 100 + '%';
            c.style.background = colors[Math.floor(Math.random() * colors.length)];
            c.style.animation = `fall ${3 + Math.random() * 2}s linear ${Math.random() * 2}s forwards`;
            c.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
            c.style.width = (5 + Math.random() * 10) + 'px';
            c.style.height = (5 + Math.random() * 10) + 'px';
            container.appendChild(c);
        }
    }
    createConfetti();
    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('set_offline.php');
    });
    </script>
</body>
</html>
