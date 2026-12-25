<?php
require '../config/koneksi.php';
harus_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') ke('dashboard.php');
cek_token();
$d = satu('SELECT * FROM laporan WHERE id = ?', [$_POST['id']]);
if ($d && (is_admin() || ($d['user_id'] == $_SESSION['id'] && $d['status'] === 'Pending'))) {
    query('DELETE FROM laporan WHERE id = ?', [$d['id']]);
    $file = '../assets/uploads/' . basename($d['foto']);
    if (is_file($file)) unlink($file);
}
ke('dashboard.php');
