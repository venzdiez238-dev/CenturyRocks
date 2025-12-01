<?php
session_start();
require 'dbcon.php';

// 🌟 Handle Forgot Username Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $_SESSION['forgot_user'] = $user;
        header("Location: forgot_questions.php");
        exit();
    } else {
        $_SESSION['error'] = "Username not found.";
        header("Location: forgot.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recover Account - Century Rocks Restaurant </title>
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

    .menu-toggle {
      display: none;
      font-size: 1.5rem;
      color: #d4af37;
      cursor: pointer;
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

    /* LEFT IMAGE PANEL */
    .left-panel {
      flex: 1;
      background: url('../Assets/index.jpg') center/cover no-repeat;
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

    /* RIGHT FORM PANEL */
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
      margin-bottom: 10px;
    }

    .description {
      color: #ccc;
      font-size: 0.85rem;
      margin-bottom: 15px;
      line-height: 1.4;
    }

    .form {
      width: 100%;
      max-width: 280px;
    }

    .form input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: none;
      border-radius: 6px;
      background: rgba(255,255,255,0.08);
      color: #fff;
      font-size: 0.9rem;
    }

    .submit {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 25px;
      background: #d4af37;
      color: #000;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.3s;
      font-size: 0.9rem;
    }
    .submit:hover {
      background: #f5d36a;
    }

    .msg {
 
      color: #d4af37;
      padding: 8px;
      border-radius: 6px;
      margin-top: 10px;
      font-size: 0.8rem;
      width: 100%;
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
      .navbar-links {
        position: fixed;
        top: 50px;
        right: -100%;
        flex-direction: column;
        align-items: center;
        background: rgba(0,0,0,0.95);
        width: 100%;
        padding: 15px 0;
        gap: 12px;
        transition: right 0.4s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(212, 175, 55, 0.15);
      }
      .navbar-links.active { 
        right: 0; 
      }
      .menu-toggle { 
        display: block; 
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
      .form {
        max-width: 260px;
      }
      .form input {
        padding: 9px;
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
        margin-bottom: 8px;
      }
      .description {
        font-size: 0.8rem;
        margin-bottom: 12px;
      }
      .form input {
        padding: 8px;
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
  <div class="navbar-logo">Century Rocks Restaurant</div>
  <nav class="navbar-links" id="navbarLinks">
    <a href="home.php"><h2>Home</h2></a>
  </nav>
  <div class="menu-toggle" id="menuToggle">☰</div>
</header>

<!-- ======================================================
     MAIN CONTENT
====================================================== -->
<div class="main-content">
  <div class="container">
    <!-- LEFT PANEL -->
    <div class="left-panel">
      <h1>Recover Your Account</h1>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <h2>Account Recovery</h2>
      <p class="description">
        Enter your username to verify your identity.
      </p>
      <form class="form" action="forgot.php" method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <button class="submit" type="submit">NEXT</button>
      </form>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="msg"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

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

const menuToggle = document.getElementById('menuToggle');
const navbarLinks = document.getElementById('navbarLinks');
menuToggle.addEventListener('click', () => navbarLinks.classList.toggle('active'));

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