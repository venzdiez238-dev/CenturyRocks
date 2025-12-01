<?php
session_start();

// COMPLETELY DESTROY SESSION
session_unset();
session_destroy();

// Clear all session cookies
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Clear any other cookies you might have
setcookie('remember_me', '', time() - 42000, '/');

// Use JavaScript to break browser history and redirect
?>
<!DOCTYPE html>
<html>
<head>
    <title>Redirecting...</title>
    <script>
        // BREAK BROWSER HISTORY CHAIN COMPLETELY
        if (window.history.replaceState) {
            window.history.replaceState(null, null, 'home.php');
        }
        
        // Clear all storage
        localStorage.clear();
        sessionStorage.clear();
        
        // Redirect using replace to prevent back button
        setTimeout(function() {
            window.location.replace("home.php?logout=success&message=Account successfully logged out!");
        }, 100);
    </script>
</head>
<body>
    <p>Finalizing logout...</p>
</body>
</html>
<?php exit(); ?>