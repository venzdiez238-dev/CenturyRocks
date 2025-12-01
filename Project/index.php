<?php
session_start();
require 'dbcon.php';

// 🔒 Login attempt & lock system
if (!isset($_SESSION['attempts'])) $_SESSION['attempts'] = 5;
if (!isset($_SESSION['lock_time'])) $_SESSION['lock_time'] = 0;
$current_time = time();

if ($_SESSION['lock_time'] > $current_time) {
    $remaining = $_SESSION['lock_time'] - $current_time;
    $_SESSION['error'] = "Locked. Wait $remaining seconds.";
} elseif ($_SESSION['lock_time'] <= $current_time && $_SESSION['attempts'] <= 0) {
    $_SESSION['attempts'] = 5;
    $_SESSION['lock_time'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['lock_time'] > $current_time) {
        header("Location: index.php");
        exit();
    }

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $_SESSION['attempts'] = 5;
        $_SESSION['lock_time'] = 0;
        $user = $res->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['attempts']--;
        if ($_SESSION['attempts'] <= 0) {
            $_SESSION['lock_time'] = $current_time + 60;
            $_SESSION['error'] = "Too many failed attempts. Locked for 60 seconds.";
        } else {
            $_SESSION['error'] = "Invalid credentials. Attempts left: {$_SESSION['attempts']}.";
        }
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Login</title>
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
.form input {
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

.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 15px 0;
  font-size: 0.85rem;
  color: rgba(255,255,255,0.8);
}

.remember-me {
  display: flex;
  align-items: center;
}

.remember-me input {
  width: auto;
  margin-right: 8px;
}

.forgot-password {
  color: rgba(255,255,255,0.8);
  text-decoration: none;
}

.forgot-password:hover {
  text-decoration: underline;
  color: #fff;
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

.countdown {
  margin-top: 8px;
  font-size: 0.8rem;
  color: #ff6b6b;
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
  .form input {
    padding: 8px;
    font-size: 0.8rem;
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
  .form input {
    padding: 7px;
    margin: 3px 0;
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
  <div class="navbar-logo">Century Rocks Restaurant</div>
  <nav class="navbar-links" id="navbarLinks">
    <a href="home.php"><h2>Home</h2></a>
  </nav>
  <div class="menu-toggle" id="menuToggle">☰</div>
</header>

<div class="main-content">
  <div class="container">
    <div class="left-panel"><h1>Welcome Back</h1></div>

    <div class="right-panel">
      <h2>Login</h2>
      <form class="form" action="index.php" method="POST">
        <input type="text" name="username" placeholder="Username" required <?php if ($_SESSION['lock_time'] > time()) echo 'disabled'; ?>>
        <input type="password" name="password" placeholder="Password" required <?php if ($_SESSION['lock_time'] > time()) echo 'disabled'; ?>>
        
        <div class="form-options">
          <div class="remember-me">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
          </div>
          <a href="forgot.php" class="forgot-password">Forget Password?</a>
        </div>
        
        <button class="submit" type="submit" <?php if ($_SESSION['lock_time'] > time()) echo 'disabled'; ?>>Login</button>
      </form>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="msg"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <?php if ($_SESSION['lock_time'] > time()): ?>
        <p class="countdown">Locked. Wait <span id="lockcd"></span> sec...</p>
        <script>
          let sec = <?php echo $_SESSION['lock_time'] - time(); ?>;
          let cd = document.getElementById("lockcd");
          let t = setInterval(() => {
            cd.textContent = sec;
            sec--;
            if (sec < 0) { clearInterval(t); location.reload(); }
          }, 1000);
        </script>
      <?php endif; ?>

      <div class="small-links">
        Don't have an account? <a href="signup.php">Register</a>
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

// Ensure no scrollbars appear
window.addEventListener('resize', function() {
  document.body.style.overflow = 'hidden';
});
</script>
</body>
</html>