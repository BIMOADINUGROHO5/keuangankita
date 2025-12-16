<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Expense Tracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container" style="max-width: 450px; text-align: center;">
        <h2>Masukkan Nama Anda</h2>
        <p style="color: #6c757d; margin-bottom: 20px;">
            Data pribadi Anda akan disimpan secara terpisah berdasarkan nama.
        </p>
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="Nama Bebas" required
                   style="width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ddd;">
            <button type="submit" class="btn">Mulai Catat Keuangan</button>
        </form>
    </div>
</body>
</html>