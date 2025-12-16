<?php
session_start();

if ($_POST && !empty(trim($_POST['username']))) {
    $username = trim($_POST['username']);
    $_SESSION['username'] = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>