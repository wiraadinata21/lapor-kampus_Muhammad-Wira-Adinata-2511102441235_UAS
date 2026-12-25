<?php
require '../config/koneksi.php';
$pesan = '';
if (isset($_POST['login'])) {
    cek_token();
    $u = satu('SELECT * FROM users WHERE username = ?', [trim($_POST['username'])]);
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $u['id'];
        $_SESSION['level'] = $u['level'];
        ke('../pages/dashboard.php');
    }
    $pesan = 'Username atau password salah';
}
require '../config/header.php';
?>
<form method="post" class="box">
    <h1>Login</h1>
    <p class="pesan"><?= aman($pesan) ?></p>
    <?= token() ?>
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Masuk</button>
</form>
<?php require '../config/footer.php';
