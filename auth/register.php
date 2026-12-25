<?php
require '../config/koneksi.php';
$pesan = '';
if (isset($_POST['daftar'])) {
    cek_token();
    $user = trim($_POST['username']);
    if ($user === '' || strlen($_POST['password']) < 6) {
        $pesan = 'Username wajib diisi dan password minimal 6 karakter';
    } elseif (satu('SELECT id FROM users WHERE username = ?', [$user])) {
        $pesan = 'Username sudah dipakai';
    } else {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        query('INSERT INTO users (username, password) VALUES (?, ?)', [$user, $hash]);
        ke('login.php');
    }
}
require '../config/header.php';
?>
<form method="post" class="box">
    <h1>Daftar</h1>
    <p class="pesan"><?= aman($pesan) ?></p>
    <?= token() ?>
    <input name="username" placeholder="Username / NIM" maxlength="50" required>
    <input type="password" name="password" placeholder="Password (min. 6)" required>
    <button name="daftar">Daftar</button>
</form>
<?php require '../config/footer.php';
