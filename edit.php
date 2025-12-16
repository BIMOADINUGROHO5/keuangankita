<?php
require 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
$id = $_GET['id'] ?? 0;

// Ambil data transaksi milik user ini
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND username = ?");
$stmt->execute([$id, $username]);
$transaction = $stmt->fetch();

// Jika data tidak ditemukan, kembali ke dashboard
if (!$transaction) {
    header("Location: dashboard.php");
    exit;
}

// Jika form disubmit
if ($_POST) {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $desc = $_POST['description'];
    $date = $_POST['transaction_date'];
    $type = $_POST['type'];

    $stmt = $pdo->prepare("UPDATE transactions SET type=?, amount=?, category=?, description=?, transaction_date=? WHERE id=? AND username=?");
    $stmt->execute([$type, $amount, $category, $desc, $date, $id, $username]);
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit <?= $transaction['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' ?></h2>
        <form method="POST">
            <input type="hidden" name="type" value="<?= htmlspecialchars($transaction['type']) ?>">
            
            <label>Jumlah: 
                <input type="number" step="0.01" name="amount" 
                       value="<?= htmlspecialchars($transaction['amount']) ?>" required>
            </label><br>
            
            <label>Kategori: 
                <input type="text" name="category" 
                       value="<?= htmlspecialchars($transaction['category']) ?>" required>
            </label><br>
            
            <label>Keterangan: 
                <textarea name="description"><?= htmlspecialchars($transaction['description']) ?></textarea>
            </label><br>
            
            <label>Tanggal: 
                <input type="date" name="transaction_date" 
                       value="<?= htmlspecialchars($transaction['transaction_date']) ?>" required>
            </label><br>
            
            <button type="submit" class="btn">Update</button>
            <a href="dashboard.php" class="btn secondary">Batal</a>
        </form>
    </div>
</body>
</html>