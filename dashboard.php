<?php
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
$month = $_GET['month'] ?? date('Y-m'); // contoh: "2025-12"

// Ambil semua transaksi bulan ini
$stmt = $pdo->prepare("
    SELECT * FROM transactions 
    WHERE username = ? AND DATE_FORMAT(transaction_date, '%Y-%m') = ?
    ORDER BY transaction_date DESC
");
$stmt->execute([$username, $month]);
$transactions = $stmt->fetchAll();

// Hitung total pemasukan & pengeluaran
$stmt = $pdo->prepare("
    SELECT 
        SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) AS total_income,
        SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) AS total_expense
    FROM transactions 
    WHERE username = ? AND DATE_FORMAT(transaction_date, '%Y-%m') = ?
");
$stmt->execute([$username, $month]);
$summary = $stmt->fetch();

$total_income = $summary['total_income'] ?? 0;
$total_expense = $summary['total_expense'] ?? 0;
$saldo = $total_income - $total_expense;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($username) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Halo, <?= htmlspecialchars($username) ?>!</h1>

        <!-- Filter Bulan -->
        <form method="GET" style="margin: 20px 0; text-align: center;">
            <label for="month">Lihat Bulan:</label>
            <input type="month" name="month" value="<?= htmlspecialchars($month) ?>" onchange="this.form.submit()">
        </form>

        <!-- Ringkasan Keuangan -->
        <div style="display: flex; gap: 12px; flex-wrap: wrap; margin: 20px 0;">
            <div style="background:#d1fae5; padding:15px; border-radius:10px; flex:1; min-width:140px; text-align:center;">
                <h3 style="margin:0; color:#065f46;">Pemasukan</h3>
                <p style="font-size:18px; font-weight:bold;">Rp <?= number_format($total_income, 0, ',', '.') ?></p>
            </div>
            <div style="background:#fee2e2; padding:15px; border-radius:10px; flex:1; min-width:140px; text-align:center;">
                <h3 style="margin:0; color:#b91c1c;">Pengeluaran</h3>
                <p style="font-size:18px; font-weight:bold;">Rp <?= number_format($total_expense, 0, ',', '.') ?></p>
            </div>
            <div style="background:<?= $saldo >= 0 ? '#dbeafe' : '#f0f9ff' ?>; 
                        border:2px solid <?= $saldo >= 0 ? '#3b82f6' : '#94a3b8' ?>;
                        padding:15px; border-radius:10px; flex:1; min-width:140px; text-align:center;">
                <h3 style="margin:0; color:<?= $saldo >= 0 ? '#1d4ed8' : '#334155' ?>;">Saldo</h3>
                <p style="font-size:18px; font-weight:bold; color:<?= $saldo >= 0 ? '#1e40af' : '#64748b' ?>;">
                    Rp <?= number_format($saldo, 0, ',', '.') ?>
                </p>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <p style="text-align:center;">
            <a href="create.php?type=income" class="btn" style="background:#10b981; margin:5px;">+ Pemasukan</a>
            <a href="create.php?type=expense" class="btn" style="background:#ef4444; margin:5px;">+ Pengeluaran</a>
            <a href="logout.php" class="btn secondary" style="margin:5px;">Logout</a>
        </p>

        <!-- Daftar Transaksi -->
        <?php if (empty($transactions)): ?>
            <p style="text-align:center; color:#6c757d; margin-top:20px;">
                Belum ada transaksi di bulan <?= date('F Y', strtotime($month . '-01')) ?>.
            </p>
        <?php else: ?>
            <h2>Transaksi – <?= date('F Y', strtotime($month . '-01')) ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                    <tr style="<?= $t['type'] === 'income' ? 'background-color:#f0fdf4;' : 'background-color:#fff1f2;' ?>">
                        <td data-label="Tanggal"><?= htmlspecialchars($t['transaction_date']) ?></td>
                        <td data-label="Jenis">
                            <span style="padding:3px 8px; border-radius:4px; font-size:12px; 
                                <?= $t['type'] === 'income' ? 'background:#dcfce7;color:#166534;' : 'background:#fee2e2;color:#991b1b;' ?>">
                                <?= $t['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' ?>
                            </span>
                        </td>
                        <td data-label="Kategori"><?= htmlspecialchars($t['category']) ?></td>
                        <td data-label="Keterangan"><?= htmlspecialchars($t['description'] ?: '-') ?></td>
                        <td data-label="Jumlah" style="font-weight:bold; <?= $t['type'] === 'income' ? 'color:#166534;' : 'color:#991b1b;' ?>">
                            Rp <?= number_format($t['amount'], 0, ',', '.') ?>
                        </td>
                        <td data-label="Aksi">
                            <a href="edit.php?id=<?= $t['id'] ?>" class="btn secondary">Edit</a>
                            <a href="delete.php?id=<?= $t['id'] ?>" class="btn" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>