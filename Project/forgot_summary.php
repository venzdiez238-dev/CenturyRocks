<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['recovery_done']) || !isset($_SESSION['verified_user'])) {
    header("Location: forgot.php");
    exit();
}

$user = $_SESSION['verified_user'];
unset($_SESSION['recovery_done']);

// Retrieve the password from database for display (since verified)
$stmt = $conn->prepare("SELECT password FROM users WHERE username = ? AND role = ?");
$stmt->bind_param("ss", $user['username'], $user['role']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$password = $row ? $row['password'] : 'Unavailable';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Summary - entury Rocks Restaurant </title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    /* ======================================================
       GLOBAL STYLE - MVCC OPTIMIZED
    ====================================================== */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      height: 100%;
      overflow: hidden;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(-45deg, #000000, #1a1a1a, #2e1f0e, #000000);
      background-size: 400% 400%;
      animation: gradientShift 20s ease infinite;
      color: #fff;
      display: flex;
      flex-direction: column;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .fade-page { opacity: 0; transition: opacity 1s ease-in-out; }
    .fade-in { opacity: 1; }
    .fade-out { opacity: 0; }

    /* ======================================================
       NAVBAR - COMPACT
    ====================================================== */
    .navbar {
      flex-shrink: 0;
      width: 95%;
      margin: 15px auto;
      height: 60px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: transparent;
      padding: 0 25px;
    }

    .navbar-logo {
      font-size: 1.3rem;
      font-weight: 600;
      color: #d4af37;
      letter-spacing: 1px;
    }

    .navbar-links {
      display: flex;
      gap: 20px;
    }
    .navbar-links a {
      color: #f5deb3;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 6px 12px;
      border-radius: 6px;
      transition: 0.3s;
    }
    .navbar-links a:hover,
    .navbar-links a.active {
      background: rgba(212, 175, 55, 0.15);
      color: #fff;
    }

    /* ======================================================
       MAIN CONTENT - FLEXIBLE FOR MVCC
    ====================================================== */
    .main-content {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 10px 20px;
      min-height: 0;
    }

    .container {
      display: flex;
      width: 95%;
      max-width: 900px;
      height: 85vh;
      max-height: 550px;
      min-height: 450px;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,215,0,0.15);
    }

    /* LEFT PANEL */
    .left-panel {
      flex: 1;
      background: url('../Assets/OIP.jpeg') center/cover no-repeat;
      position: relative;
      min-width: 0;
    }
    .left-panel::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.6);
    }
    .left-panel h1 {
      position: absolute;
      bottom: 20px;
      left: 20px;
      font-size: 1.6rem;
      color: #d4af37;
      text-shadow: 0 2px 10px rgba(0,0,0,0.8);
      z-index: 2;
    }

    /* RIGHT PANEL */
    .right-panel {
      flex: 0.7;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: rgba(15, 15, 15, 0.85);
      backdrop-filter: blur(10px);
      padding: 30px;
      text-align: center;
      min-width: 0;
    }

    .right-panel h2 {
      color: #d4af37;
      font-size: 1.5rem;
      margin-bottom: 15px;
    }

    .info-list {
      text-align: left;
      margin: 15px 0;
      background: rgba(255,255,255,0.06);
      padding: 15px;
      border-radius: 10px;
      border: 1px solid rgba(212,175,55,0.2);
      width: 100%;
      max-width: 300px;
    }
    .info-list p {
      margin: 8px 0;
      color: #f5deb3;
      font-size: 0.9rem;
    }
    .info-list strong {
      color: #d4af37;
    }

    .small-links {
      margin-top: 12px;
      font-size: 0.85rem;
    }
    .small-links a {
      color: #d4af37;
      text-decoration: none;
    }
    .small-links a:hover {
      text-decoration: underline;
    }

    /* ======================================================
       RESPONSIVE DESIGN
    ====================================================== */
    @media(max-width: 850px) {
      .container {
        flex-direction: column;
        height: 90vh;
        max-height: 600px;
      }
      .left-panel {
        flex: 0.4;
        min-height: 150px;
      }
      .left-panel h1 {
        font-size: 1.4rem;
        bottom: 15px;
        left: 15px;
      }
      .right-panel {
        flex: 0.6;
        padding: 25px;
      }
      .right-panel h2 {
        font-size: 1.3rem;
      }
    }

    @media(max-width: 700px) {
      .navbar {
        height: 50px;
        margin: 10px auto;
        padding: 0 15px;
      }
      .navbar-logo {
        font-size: 1.1rem;
      }
      
      .container {
        height: 85vh;
        width: 98%;
      }
    }

    @media(max-width: 480px) {
      .main-content {
        padding: 5px;
      }
      .container {
        height: 80vh;
        max-height: 500px;
      }
      .right-panel {
        padding: 20px;
      }
      .info-list {
        padding: 12px;
        max-width: 280px;
      }
      .info-list p {
        font-size: 0.85rem;
      }
    }

    @media(max-height: 600px) {
      .navbar {
        height: 45px;
      }
      .container {
        height: 85vh;
        max-height: 400px;
      }
      .right-panel h2 {
        font-size: 1.2rem;
        margin-bottom: 10px;
      }
      .info-list {
        margin: 10px 0;
        padding: 12px;
      }
      .info-list p {
        margin: 6px 0;
      }
    }
  </style>
</head>

<body class="fade-page">

<!-- ======================================================
     NAVBAR
====================================================== -->
<header class="navbar">
  <div class="navbar-logo">Century Rocks Restaurant </div>
  <nav class="navbar-links">
    <a href="home.php"></a>
    <a href="menu.php"></a>
    <a href="about.php"></a>
    <a href="index.php" class=</a>
  </nav>
</header>

<!-- ======================================================
     MAIN CONTENT
====================================================== -->
<div class="main-content">
  <div class="container">
    <!-- LEFT PANEL -->
    <div class="left-panel">
      <h1>Account Details</h1>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <h2>Verified User Information</h2>
      <div class="info-list">
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
        <p><strong>Password:</strong> <?php echo htmlspecialchars($password); ?></p>
      </div>

      <div class="small-links">
        <a href="index.php">Back to Login</a>
      </div>
    </div>
  </div>
</div>

<!-- ======================================================
     SCRIPT
====================================================== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("fade-in");
});

document.querySelectorAll("a[href]").forEach(link => {
  const sameHost = link.hostname === window.location.hostname;
  if (sameHost && !link.href.includes('#')) {
    link.addEventListener("click", e => {
      e.preventDefault();
      const target = link.href;
      document.body.classList.remove("fade-in");
      document.body.classList.add("fade-out");
      setTimeout(() => { window.location.href = target; }, 800);
    });
  }
});

// Ensure no scrollbars appear
window.addEventListener('resize', function() {
  document.body.style.overflow = 'hidden';
});
</script>
</body>
</html>