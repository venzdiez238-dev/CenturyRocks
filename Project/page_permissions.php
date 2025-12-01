<?php
// =============================================
// PAGE-LEVEL PERMISSION CHECKER
// Include this at the top of each protected page
// =============================================

// Include the main access control
require_once 'access_control.php';

// Function to display permission message on pages
function displayPermissionMessage() {
    if (isset($_SESSION['view_only']) && $_SESSION['view_only']) {
        echo '<div style="background: #ffeb3b; color: #000; padding: 10px; margin: 10px 0; border-radius: 5px; text-align: center;">
                <strong>🔒 View Only Mode:</strong> You can view this page but cannot make changes.
              </div>';
    }
}

// Function to check if user can perform actions
function canUserEdit() {
    return isset($_SESSION['can_edit']) && $_SESSION['can_edit'];
}

// Function to restrict form submissions for view-only users
function restrictViewOnlyUsers() {
    if (isset($_SESSION['view_only']) && $_SESSION['view_only'] && $_SERVER['REQUEST_METHOD'] === 'POST') {
        die('<div style="text-align: center; padding: 50px; color: #ff375f;">
                <h2>🚫 Action Denied</h2>
                <p>Your role does not permit making changes to this page.</p>
                <a href="'.$_SERVER['PHP_SELF'].'">Go Back</a>
             </div>');
    }
}

// Apply restrictions for view-only users
restrictViewOnlyUsers();
?>