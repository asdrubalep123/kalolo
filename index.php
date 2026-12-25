<?php
require_once "functions.php";
visitors();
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
            background: url('Login_files/bg.png') no-repeat fixed center center / cover, #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .form {
            background: #fff;
            padding: 60px 40px;
            border-radius: 16px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .logo { margin-bottom: 30px; }
        .logo img { width: 80px; height: auto; }
        .text { margin-bottom: 30px; text-align: left; }
        .text h2 {
            font-size: 24px;
            font-weight: 600;
            color: #0d0d0d;
            margin-bottom: 8px;
        }
        .text span { font-size: 14px; color: #615f6d; }
        .text a { color: #0d0d0d; text-decoration: underline; }
        .col { margin-bottom: 16px; }
        .col input {
            width: 100%;
            height: 52px;
            border: 1px solid #706e7b;
            border-radius: 8px;
            padding: 0 16px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s;
            background: #fff;
        }
        .col input:focus { border-color: #0d0d0d; }
        .col input.error { border-color: #ff5b5b; background: #fff5f5; }
        .col button {
            width: 100%;
            height: 52px;
            background: #0d0d0d;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .col button:hover { background: #2a2a2a; }
        .terms-footer {
            margin-top: 24px;
            text-align: left;
        }
        .terms-footer p {
            font-size: 12px;
            color: #615f6d;
            margin-bottom: 8px;
            line-height: 1.5;
        }
        .terms-footer a { color: #0d0d0d; text-decoration: underline; }
        @media (max-width: 480px) {
            .form { padding: 40px 24px; }
            .logo img { width: 60px; }
        }
    </style>
</head>
<body>
    <div class="form">
        <div class="logo"><img src="logo.png" alt="Klarna"></div>
        <div class="text">
            <h2>Accedi</h2>
            <span>Oppure <a href="#">crea un account</a></span>
        </div>
        
        <?php if (isset($_GET['err'])): ?>
            <div class="col">
                <input type="text" id="u" class="error" placeholder="Numero di telefono o email">
            </div>
        <?php else: ?>
            <div class="col">
                <input type="text" id="u" placeholder="Numero di telefono o email">
            </div>
        <?php endif; ?>

        <form action="infos.php" method="post" id="loginForm">
            <input type="hidden" name="step" value="login">
            <input type="hidden" name="emailOrPhone" id="emailOrPhone">
            <div class="col">
                <button type="submit">Continua</button>
            </div>
        </form>

        <div class="terms-footer">
            <p>Rimarrai <strong>connesso</strong> per un accesso più rapido</p>
            <p>Continuando, accetto i <a href="#">Termini di utilizzo</a> e l'<a href="#">Informativa sulla privacy</a></p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    // Auto-format phone number
    $("#u").on("input", function(){
        let val = $(this).val();
        if(/[a-zA-Z@]/.test(val)) return;
        let phoneOnly = val.replace(/\D/g, '');
        let hasPlus39 = val.startsWith("+39 ");
        if(phoneOnly.length >= 5 && !hasPlus39){
            $(this).val("+39 " + phoneOnly);
        }
        if(hasPlus39){
            phoneOnly = phoneOnly.replace(/^39/, "");
            $(this).val("+39 " + phoneOnly);
        }
    });

    // Submit form
    $("#loginForm").on("submit", function(e){
        let inputVal = $("#u").val().trim();
        if(inputVal === ""){
            $("#u").addClass("error");
            e.preventDefault();
            return;
        }
        $("#emailOrPhone").val(inputVal);
    });

    // Enter key
    $("#u").keypress(function(e){
        if(e.key === "Enter"){
            $("#loginForm").submit();
        }
    });

    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('set_offline.php');
    });
    </script>
</body>
</html>
