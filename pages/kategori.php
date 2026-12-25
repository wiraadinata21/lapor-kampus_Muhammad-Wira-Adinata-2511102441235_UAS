<?php
require '../config/koneksi.php';
harus_login();
if (!is_admin()) ke('dashboard.php');
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    try {
        if (isset($_POST['tambah'])) query('INSERT INTO kategori (nama) VALUES (?)', [$_POST['nama']]);
        if (isset($_POST['ubah'])) query('UPDATE kategori SET nama = ? WHERE id = ?', [$_POST['nama'], $_POST['ubah']]);
        if (isset($_POST['hapus'])) query('DELETE FROM kategori WHERE id = ?', [$_POST['hapus']]);
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Gagal: nama sudah ada atau kategori sedang dipakai';
    }
}
require '../config/header.php';
?>
<h1>Kategori</h1>
<p class="pesan"><?= aman($pesan) ?></p>
<form method="post" class="cari">
    <?= token() ?>
    <input name="nama" placeholder="Kategori baru" maxlength="50" required>
    <button name="tambah">Tambah</button>
</form>
<?php foreach (query('SELECT * FROM kategori') as $k): ?>
    <form method="post" class="cari">
        <?= token() ?>
        <input name="nama" value="<?= aman($k['nama']) ?>" maxlength="50" required>
        <button name="ubah" value="<?= $k['id'] ?>">Simpan</button>
        <button class="merah" name="hapus" value="<?= $k['id'] ?>">Hapus</button>
    </form>
<?php endforeach; ?>
<?php require '../config/footer.php';
