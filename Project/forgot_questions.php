<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['forgot_user'])) {
    header("Location: forgot.php");
    exit();
}

$user = $_SESSION['forgot_user']; // Contains username & role

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q1 = trim($_POST['q1']);
    $q2 = trim($_POST['q2']);
    $q3 = trim($_POST['q3']);
    $q4 = trim($_POST['q4']);
    $q5 = trim($_POST['q5']);
    $token = isset($_POST['token']) ? trim($_POST['token']) : '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $user['username'], $user['role']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $correct =
            $row['q1'] === $q1 &&
            $row['q2'] === $q2 &&
            $row['q3'] === $q3 &&
            $row['q4'] === $q4 &&
            $row['q5'] === $q5;

        if ($user['role'] === 'Owner') {
            $correct = $correct && ($row['token'] === $token);
        }

        if ($correct) {
            $_SESSION['recovery_done'] = true;
            $_SESSION['verified_user'] = [
                'username' => $row['username'],
                'role' => $row['role'],
                'token' => $row['token']
            ];
            header("Location: forgot_summary.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect answers. Please try again.";
            header("Location: forgot_questions.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "User not found.";
        header("Location: forgot_questions.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Security Questions - Century Rocks Restaurant </title>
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
      max-height: 600px;
      min-height: 500px;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,215,0,0.15);
    }

    /* LEFT IMAGE PANEL */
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
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: rgba(15, 15, 15, 0.85);
      backdrop-filter: blur(10px);
      padding: 25px;
      text-align: center;
      min-width: 0;
      overflow-y: auto;
    }

    .right-panel h2 {
      color: #d4af37;
      font-size: 1.5rem;
      margin-bottom: 10px;
    }

    .role-badge {
      background: rgba(212,175,55,0.1);
      border: 1px solid rgba(212,175,55,0.4);
      color: #f5d36a;
      padding: 6px 14px;
      border-radius: 10px;
      display: inline-block;
      margin-bottom: 15px;
      font-size: 0.85rem;
    }

    .form {
      width: 100%;
      max-width: 280px;
    }

    .form input {
      width: 100%;
      padding: 9px;
      margin: 6px 0;
      border: none;
      border-radius: 6px;
      background: rgba(255,255,255,0.08);
      color: #fff;
      font-size: 0.85rem;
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
      margin-top: 8px;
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
      margin-top: 8px;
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

    /* Hide scrollbar for right panel */
    .right-panel::-webkit-scrollbar {
      width: 0px;
      background: transparent;
    }

    /* ======================================================
       RESPONSIVE DESIGN
    ====================================================== */
    @media(max-width: 850px) {
      .container {
        flex-direction: column;
        height: 90vh;
        max-height: 700px;
      }
      .left-panel {
        flex: 0.3;
        min-height: 120px;
      }
      .left-panel h1 {
        font-size: 1.4rem;
        bottom: 15px;
        left: 15px;
      }
      .right-panel {
        flex: 0.7;
        padding: 20px;
        justify-content: flex-start;
        padding-top: 25px;
      }
      .form {
        max-width: 260px;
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
      .right-panel h2 {
        font-size: 1.3rem;
      }
    }

    @media(max-width: 480px) {
      .main-content {
        padding: 5px;
      }
      .container {
        height: 80vh;
        max-height: 550px;
      }
      .right-panel {
        padding: 15px;
      }
      .form {
        max-width: 240px;
      }
      .form input {
        padding: 8px;
        font-size: 0.8rem;
      }
    }

    @media(max-height: 600px) {
      .navbar {
        height: 45px;
      }
      .container {
        height: 85vh;
        max-height: 450px;
      }
      .right-panel h2 {
        font-size: 1.2rem;
        margin-bottom: 8px;
      }
      .role-badge {
        margin-bottom: 10px;
        font-size: 0.8rem;
      }
      .form input {
        padding: 7px;
        margin: 4px 0;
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
  <nav class="navbar-links" id="navbarLinks">
    <a href="home.php"></a>
    <a href="menu.php"></a>
    <a href="about.php"></a>
    <a href="index.php" class=></a>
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
      <h1>Security Verification</h1>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <h2>Answer Security Questions</h2>
      <p class="role-badge">Role: <?php echo htmlspecialchars($user['role']); ?></p>
      <form method="POST" class="form">
        <input type="text" name="q1" placeholder="Answer for Question 1" required>
        <input type="text" name="q2" placeholder="Answer for Question 2" required>
        <input type="text" name="q3" placeholder="Answer for Question 3" required>
        <input type="text" name="q4" placeholder="Answer for Question 4" required>
        <input type="text" name="q5" placeholder="Answer for Question 5" required>

        <?php if ($user['role'] === "Owner"): ?>
          <input type="text" name="token" placeholder="Enter Owner Token" required>
        <?php endif; ?>

        <button type="submit" class="submit">Continue</button>
      </form>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="msg"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <div class="small-links">
        <a href="index.php">Cancel</a>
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