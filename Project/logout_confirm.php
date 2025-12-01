<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - Century Rocks</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        
        .logout-container {
            background: rgba(255,255,255,0.1);
            padding: 40px;
            border-radius: 15px;
            border: 2px solid #d4af37;
            backdrop-filter: blur(10px);
        }
        
        .logout-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        
        .logout-message {
            font-size: 24px;
            margin-bottom: 20px;
            color: #d4af37;
        }
        
        .logout-submessage {
            color: #bbbbbb;
            margin-bottom: 30px;
        }
        
        .loading-bar {
            width: 200px;
            height: 4px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .loading-progress {
            width: 100%;
            height: 100%;
            background: #d4af37;
            animation: loading 3s linear forwards;
        }
        
        @keyframes loading {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        <div class="logout-message">Logging you out...</div>
        <div class="logout-submessage">Account successfully logged out!</div>
        <div class="loading-bar">
            <div class="loading-progress"></div>
        </div>
    </div>

    <script>
        // Show notification for 3 seconds, then destroy session and redirect
        setTimeout(function() {
            // Use replace to prevent back button from coming back here
            window.location.replace("logout_destroy.php");
        }, 3000);
    </script>
</body>
</html>