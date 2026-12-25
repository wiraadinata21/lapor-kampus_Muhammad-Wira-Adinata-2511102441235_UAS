<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lapor Kampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h2>Lapor Kampus</h2>
    <nav>
        <?php if (isset($_SESSION['id'])): ?>
            <a href="../pages/dashboard.php">Beranda</a>
            <?php if (is_admin()): ?>
                <a href="../pages/kategori.php">Kategori</a>
            <?php else: ?>
                <a href="../pages/tambah.php">Buat Laporan</a>
            <?php endif; ?>
            <a href="../auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Daftar</a>
        <?php endif; ?>
    </nav>
</header>
<main>
