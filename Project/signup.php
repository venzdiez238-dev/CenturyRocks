<?php
session_start();
require 'dbcon.php';

// 🌟 Handle Signup Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role     = trim($_POST['role']);
    $q1       = trim($_POST['q1']);
    $q2       = trim($_POST['q2']);
    $q3       = trim($_POST['q3']);
    $q4       = trim($_POST['q4']);
    $q5       = trim($_POST['q5']);
    $token    = ($role === 'Owner') ? trim($_POST['token']) : '';

    // Prevent multiple owners
    if ($role === 'Owner') {
        $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM users WHERE role = 'Owner'");
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        if ($row['cnt'] > 0) {
            $_SESSION['error'] = "Only one Owner can be registered.";
            header("Location: signup.php"); exit();
        }
    }

    // Check duplicate username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Username already exists.";
        header("Location: signup.php"); exit();
    }

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users 
        (username, password, role, q1, q2, q3, q4, q5, token) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $username, $password, $role, $q1, $q2, $q3, $q4, $q5, $token);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Your account has successfully registered!";
        header("Location: success.php"); exit();
    } else {
        $_SESSION['error'] = "Something went wrong. Try again.";
        header("Location: signup.php"); exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Register</title>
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
  background: linear-gradient(-45deg, #000, #1a1a1a, #2e1f0e, #000);
  background-size: 400% 400%;
  animation: gradientShift 18s ease infinite;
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
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: transparent;
  height: 60px;
}
.navbar-logo {
  font-size: 1.3rem;
  font-weight: 600;
  color: #d4af37;
  letter-spacing: 1px;
  text-shadow: 0 0 6px rgba(212,175,55,0.6);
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
  background: rgba(212,175,55,0.15);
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
  max-width: 1000px;
  height: 85vh;
  max-height: 600px;
  min-height: 500px;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 0 25px rgba(0,0,0,0.5);
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,215,0,0.15);
}

/* LEFT PANEL */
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
  background: rgba(0,0,0,0.55);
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

/* RIGHT PANEL - COMPACT */
.right-panel {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: rgba(15,15,15,0.85);
  backdrop-filter: blur(10px);
  padding: 30px;
  text-align: center;
  min-width: 0;
  overflow-y: auto;
}
.right-panel h2 {
  color: #d4af37;
  font-size: 1.5rem;
  margin-bottom: 15px;
}

/* FORM - COMPACT */
.form {
  width: 100%;
  max-width: 300px;
  margin-top: 5px;
}
.form input,
.form select {
  width: 100%;
  padding: 9px;
  margin: 5px 0;
  border: none;
  border-radius: 6px;
  background: rgba(255,255,255,0.08);
  color: #f5deb3;
  font-size: 0.85rem;
  outline: none;
}
.form select option {
  background: #1a1a1a;
  color: #f5deb3;
}

.security-questions {
  margin-top: 10px;
  padding-top: 10px;
  border-top: 1px solid rgba(212,175,55,0.2);
}

.security-title {
  color: #d4af37;
  font-size: 0.9rem;
  margin-bottom: 8px;
  font-weight: 600;
}

/* Button */
.submit {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 25px;
  background: linear-gradient(90deg, #d4af37, #b8860b);
  color: #000;
  font-weight: 600;
  cursor: pointer;
  margin-top: 8px;
  transition: 0.3s;
  font-size: 0.9rem;
}
.submit:hover {
  background: linear-gradient(90deg, #f5d36a, #d4af37);
}

/* Error Message */
.msg {
  
  color: #d4af37;
  padding: 6px;
  border-radius: 6px;
  margin-top: 8px;
  font-size: 0.8rem;
  width: 100%;
}

/* Bottom Links */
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
@media(max-width: 900px) {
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
    padding-top: 30px;
  }
  .form {
    max-width: 280px;
  }
}

@media(max-width: 700px) {
  .navbar {
    height: 50px;
    margin: 10px auto;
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

/* Extra small devices */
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
    max-width: 260px;
  }
  .form input,
  .form select {
    padding: 8px;
    font-size: 0.8rem;
  }
  .security-title {
    font-size: 0.85rem;
  }
}

/* Height-based adjustments */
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
    margin-bottom: 10px;
  }
  .form input,
  .form select {
    padding: 7px;
    margin: 3px 0;
  }
  .security-questions {
    margin-top: 5px;
    padding-top: 5px;
  }
}

/* Ensure no scrollbars */
.right-panel::-webkit-scrollbar {
  width: 0px;
  background: transparent;
}
</style>
</head>

<body class="fade-page">
<header class="navbar">
  <div class="navbar-logo">Century Rocks Restaurant </div>
  <nav class="navbar-links" id="navbarLinks">
    <a href="home.php"><h2>Home</h2></a>
  </nav>
  <div class="menu-toggle" id="menuToggle">☰</div>
</header>

<div class="main-content">
  <div class="container">
    <div class="left-panel"><h1>Join Century Rocks Restaurant </h1></div>

    <div class="right-panel">
      <h2>Create Account</h2>
      <form class="form" action="signup.php" method="POST">
        <input type="text" name="username" placeholder="Choose Username" required>
        <input type="password" name="password" placeholder="Choose Password" required>

        <select name="role" id="roleSelect" required onchange="toggleToken(this)">
          <option value="">-- Select Role --</option>
          <option value="Owner">Owner</option>
          <option value="Manager">Manager</option>
          <option value="Staff">Staff</option>
        </select>

        <div id="tokenField" style="display:none;">
          <input type="text" name="token" placeholder="Enter Owner Token">
        </div>

        <div class="security-questions">
          <div class="security-title">Security Questions</div>
          <input type="text" name="q1" placeholder="Favorite dish?" required>
          <input type="text" name="q2" placeholder="Father's name?" required>
          <input type="text" name="q3" placeholder="Favorite color?" required>
          <input type="text" name="q4" placeholder="Mother's name?" required>
          <input type="text" name="q5" placeholder="Pet's name?" required>
        </div>

        <button class="submit" type="submit">Sign Up</button>
      </form>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="msg"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <div class="small-links">
        <a href="index.php">← Back to Login</a>
      </div>
    </div>
  </div>
</div>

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

function toggleToken(sel){
  const role = sel.value;
  document.getElementById('tokenField').style.display = (role === 'Owner') ? 'block' : 'none';
}

// Ensure no scrollbars appear
window.addEventListener('resize', function() {
  document.body.style.overflow = 'hidden';
});
</script>
</body>
</html>