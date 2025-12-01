<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Success - Quick Service Restaurant</title>

  <style>
    /* ======================================================
       GLOBAL THEME: Black + Gold Fine Dining
    ====================================================== */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0a0a0a 40%, #1a1a1a 100%);
      color: #f5f5f5;
      overflow: hidden;
    }

    /* Fade Animations */
    .fade-page { opacity: 0; transition: opacity 1s ease-in-out; }
    .fade-in { opacity: 1; }
    .fade-out { opacity: 0; }

    /* ======================================================
       NAVBAR (Clean logo only, not fixed)
    ====================================================== */
    .navbar {
      width: 100%;
      background: transparent;
      padding: 20px 60px;
      display: flex;
      justify-content: center;
      align-items: center;
      box-sizing: border-box;
    }

    .navbar-logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: #d4af37;
      letter-spacing: 1px;
    }

    /* ======================================================
       MAIN SUCCESS CONTAINER
    ====================================================== */
    .success-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 100px);
      padding: 20px;
    }

    .success-card {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 215, 0, 0.2);
      border-radius: 20px;
      padding: 60px 40px;
      width: 100%;
      max-width: 500px;
      text-align: center;
      backdrop-filter: blur(10px);
      box-shadow: 0 0 30px rgba(0,0,0,0.6);
    }

    .success-card h2 {
      font-size: 2rem;
      color: #d4af37;
      margin-bottom: 20px;
      letter-spacing: 1px;
    }

    .success-card p {
      font-size: 1.1rem;
      color: #ddd;
      margin-bottom: 40px;
      line-height: 1.6;
    }

    .success-btn {
      display: inline-block;
      background: linear-gradient(90deg, #d4af37, #b8860b);
      color: #000;
      font-weight: 600;
      border: none;
      padding: 12px 35px;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .success-btn:hover {
      background: linear-gradient(90deg, #f5d36a, #d4af37);
      transform: scale(1.05);
    }

    /* ======================================================
       RESPONSIVE
    ====================================================== */
    @media (max-width: 768px) {
      .success-card {
        padding: 40px 25px;
      }
    }
  </style>
</head>

<body class="fade-page">

  <!-- ==========================
       NAVBAR (Logo Only)
  =========================== -->
  <header class="navbar">
    <div class="navbar-logo">Century Rocks Restaurant </div>
  </header>

  <!-- ==========================
       SUCCESS MESSAGE
  =========================== -->
  <div class="success-wrapper">
    <div class="success-card">
      <h2>🎉 Registration Successful!</h2>
      <p>Your account has been successfully created.<br>Welcome to Century Rocks Restaurant  — Quick Service Restaurant.</p>
      <a href="index.php" class="success-btn">Return to Login</a>
    </div>
  </div>

  <!-- ==========================
       FADE TRANSITION SCRIPT
  =========================== -->
  <script>
    window.addEventListener("DOMContentLoaded", () => {
      document.body.classList.add("fade-in");
    });

    document.querySelectorAll('a.success-btn').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const href = this.getAttribute('href');
        document.body.classList.remove('fade-in');
        document.body.classList.add('fade-out');
        setTimeout(() => window.location.href = href, 1000);
      });
    });
  </script>

</body>
</html>
