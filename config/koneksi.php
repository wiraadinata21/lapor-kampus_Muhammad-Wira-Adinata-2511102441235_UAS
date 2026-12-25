<?php
session_start();
$koneksi = mysqli_connect('localhost', 'root', '', 'db_lapor');

// Semua query memakai prepared statement (anti SQL Injection)
function query($sql, $data = []) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_execute($stmt, $data);
    return mysqli_stmt_get_result($stmt);
}
function satu($sql, $data = []) { return mysqli_fetch_assoc(query($sql, $data)); }
// Anti XSS
function aman($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES); }
function ke($url) { header("Location: $url"); exit; }
function harus_login() { if (!isset($_SESSION['id'])) ke('../auth/login.php'); }
function is_admin() { return ($_SESSION['level'] ?? '') === 'admin'; }
// Token agar form tidak bisa dikirim dari website lain
function token() {
    $_SESSION['token'] ??= bin2hex(random_bytes(16));
    return "<input type='hidden' name='token' value='{$_SESSION['token']}'>";
}
function cek_token() {
    if (($_POST['token'] ?? '') !== ($_SESSION['token'] ?? null)) die('Permintaan tidak valid');
}
// Upload foto. Hasil: nama file, atau null jika tidak valid
function upload($file) {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($file['error'] !== 0 || $file['size'] > 2000000) return null;
    if (!in_array($ext, ['jpg', 'jpeg', 'png']) || !getimagesize($file['tmp_name'])) return null;
    $nama = uniqid() . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], "../assets/uploads/$nama") ? $nama : null;
}
