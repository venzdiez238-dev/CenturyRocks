<?php
session_start();
include("../Project/dbcon.php");

if (isset($_SESSION['locked']) && time() < $_SESSION['locked']) {
  header("Location: lockscreen.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Crimson Portal</title>
  <link rel="stylesheet" href="Assets/Style.css">
</head>
<body>
  <div class="login-container">
    <h1 class="brand">CRIMSON<span>PORTAL</span></h1>
    <form class="login-form" action="loginprocess.php" method="POST">
      <h2>Welcome Back</h2>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login" class="btn-login">Log In</button>

      <div class="small-links">
        <a href="forgot.php">Forgot Password?</a>
      </div>
    </form>
  </div>
</body>
</html>
