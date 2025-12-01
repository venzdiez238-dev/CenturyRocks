<?php
session_start();

// Simply redirect to confirmation page
header("Location: logout_confirm.php");
exit();
?>