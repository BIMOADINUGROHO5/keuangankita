<?php
require 'config.php';
if (!isset($_SESSION['username'])) exit;

$id = $_GET['id'] ?? 0;
$username = $_SESSION['username'];

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND username = ?");
$stmt->execute([$id, $username]);

header("Location: dashboard.php");
exit;
?>