<?php
// admin/logout.php
require_once '../config/session.php';

// Destroy the session completely
session_destroy();

// Clear all session variables
$_SESSION = array();

// Delete the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Redirect to homepage (index.php)
header('Location: ../index.php');
exit;
?>