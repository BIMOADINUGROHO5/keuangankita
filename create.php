<?php
require 'config.php';
if (!isset($_SESSION['username'])) exit;

$type = $_GET['type'] ?? 'expense';
if (!in_array($type, ['income', 'expense'])) $type = 'expense';

if ($_POST) {
    $username = $_SESSION['username'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $desc = $_POST['description'];
    $date = $_POST['transaction_date'];
    $type = $_POST['type'];

    $stmt = $pdo->prepare("INSERT INTO transactions (username, type, amount, category, description, transaction_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$username, $type, $amount, $category, $desc, $date]);
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah <?= $type === 'income' ? 'Pemasukan' : 'Pengeluaran' ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah <?= $type === 'income' ? 'Pemasukan' : 'Pengeluaran' ?></h2>
        <form method="POST">
            <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
            <label>Jumlah: <input type="number" step="0.01" name="amount" required></label><br>
            <label>Kategori: <input type="text" name="category" required></label><br>
            <label>Keterangan: <textarea name="description"></textarea></label><br>
            <label>Tanggal: <input type="date" name="transaction_date" required></label><br>
            <button type="submit" class="btn">Simpan</button>
            <a href="dashboard.php" class="btn secondary">Batal</a>
        </form>
    </div>
</body>
</html>