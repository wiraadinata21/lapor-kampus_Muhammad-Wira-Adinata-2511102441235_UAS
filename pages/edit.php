<?php
require '../config/koneksi.php';
harus_login();
$id = (int) ($_GET['id'] ?? 0);
$d = satu('SELECT * FROM laporan WHERE id = ?', [$id]);
if (!$d || (!is_admin() && ($d['user_id'] != $_SESSION['id'] || $d['status'] !== 'Pending'))) ke('dashboard.php');

if (isset($_POST['simpan'])) {
    cek_token();
    if (is_admin()) {
        query('UPDATE laporan SET status = ?, tanggapan = ? WHERE id = ?',
              [$_POST['status'], $_POST['tanggapan'], $id]);
    } else {
        query('UPDATE laporan SET kategori_id = ?, judul = ?, isi = ? WHERE id = ?',
              [$_POST['kategori'], $_POST['judul'], $_POST['isi'], $id]);
    }
    ke('dashboard.php');
}
require '../config/header.php';
?>
<form method="post" class="box">
    <h1><?= is_admin() ? 'Tanggapi' : 'Edit' ?> Laporan</h1>
    <?= token() ?>
    <?php if (is_admin()): ?>
        <h3><?= aman($d['judul']) ?></h3>
        <select name="status">
            <?php foreach (['Pending', 'Diproses', 'Selesai'] as $s): ?>
                <option <?= $d['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <textarea name="tanggapan" placeholder="Tanggapan" rows="5"><?= aman($d['tanggapan']) ?></textarea>
    <?php else: ?>
        <select name="kategori">
            <?php foreach (query('SELECT * FROM kategori') as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $k['id'] == $d['kategori_id'] ? 'selected' : '' ?>><?= aman($k['nama']) ?></option>
            <?php endforeach; ?>
        </select>
        <input name="judul" value="<?= aman($d['judul']) ?>" maxlength="100" required>
        <textarea name="isi" rows="5" required><?= aman($d['isi']) ?></textarea>
    <?php endif; ?>
    <button name="simpan">Simpan</button>
</form>
<?php require '../config/footer.php';
