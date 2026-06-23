<?php
session_start();

// destroy all session data
session_unset();
session_destroy();

// redirect to home page (dashboard)
header("Location: dashboard.php");
exit();
?>