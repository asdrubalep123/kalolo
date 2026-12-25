<?php
require_once "functions.php";
update_current_page("OTP Email");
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
        .logo { margin-bottom: 20px; }
        .logo img { width: 120px; height: auto; }
        .icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffb3c7 0%, #ff8fab 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        .icon i { font-size: 24px; color: #fff; }
        .title {
            font-size: 24px;
            font-weight: 700;
            color: #0d0d0d;
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 14px;
            color: #615f6d;
            margin-bottom: 20px;
        }
        .error-box {
            background: #fff5f5;
            border: 1px solid #ff5b5b;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 16px;
            color: #ff5b5b;
            font-size: 14px;
        }
        .info-box {
            background: #f7f7f7;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #615f6d;
        }
        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .otp-inputs input {
            width: 48px;
            height: 56px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            background: #fafafa;
            transition: all 0.2s;
        }
        .otp-inputs input:focus {
            border-color: #ffb3c7;
            background: #fff;
            outline: none;
        }
        .btn {
            width: 100%;
            height: 52px;
            background: linear-gradient(135deg, #0d0d0d 0%, #2a2a2a 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .resend {
            font-size: 13px;
            color: #615f6d;
            margin-top: 16px;
        }
        .resend a { color: #0d0d0d; }
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            font-size: 12px;
        }
        .footer-links a { color: #615f6d; text-decoration: none; }
        @media (max-width: 480px) {
            .container { padding: 32px 24px; }
            .logo img { width: 100px; }
            .otp-inputs input { width: 42px; height: 50px; font-size: 18px; }
            .otp-inputs { gap: 6px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"><img src="logo.png" alt="Klarna"></div>
        <div class="icon"><i class="fas fa-envelope"></i></div>
        <h1 class="title">Verifica la tua email</h1>
        <p class="subtitle">Abbiamo inviato un codice via email</p>
        
        <?php if (isset($_GET['err'])): ?>
            <div class="error-box"><i class="fa-solid fa-circle-exclamation"></i> Codice non valido. Riprova.</div>
        <?php endif; ?>

        <div class="info-box">Inserisci il codice a 6 cifre</div>

        <form action="infos.php" method="post" id="otpForm">
            <input type="hidden" name="step" value="<?php echo isset($_GET['err']) ? 'otp-mail-error' : 'otp-mail'; ?>">
            <input type="hidden" name="otp_code" id="otp_code">
            
            <div class="otp-inputs">
                <input type="text" maxlength="1" name="otp1" required autocomplete="off">
                <input type="text" maxlength="1" name="otp2" required autocomplete="off">
                <input type="text" maxlength="1" name="otp3" required autocomplete="off">
                <input type="text" maxlength="1" name="otp4" required autocomplete="off">
                <input type="text" maxlength="1" name="otp5" required autocomplete="off">
                <input type="text" maxlength="1" name="otp6" required autocomplete="off">
            </div>
            
            <button type="submit" class="btn">Verifica</button>
        </form>

        <p class="resend">Non hai ricevuto il codice? <a href="#">Invia di nuovo</a></p>
        <div class="footer-links">
            <a href="#">Termini</a>
            <a href="#">Privacy</a>
            <a href="#">Assistenza</a>
        </div>
    </div>
    <script>
    const otpInputs = document.querySelectorAll('.otp-inputs input');
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }
            updateOtpCode();
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                otpInputs[index - 1].focus();
            }
        });
        input.addEventListener('keypress', (e) => {
            if (!/[0-9]/.test(e.key)) e.preventDefault();
        });
    });
    function updateOtpCode() {
        let code = '';
        otpInputs.forEach(input => code += input.value);
        document.getElementById('otp_code').value = code;
    }
    document.getElementById('otpForm').addEventListener('submit', (e) => {
        updateOtpCode();
        if (document.getElementById('otp_code').value.length !== 6) {
            e.preventDefault();
            alert('Inserisci il codice completo a 6 cifre');
        }
    });
    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('set_offline.php');
    });
    </script>
</body>
</html>
