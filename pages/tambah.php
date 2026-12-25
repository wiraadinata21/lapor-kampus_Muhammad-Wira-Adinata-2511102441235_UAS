<?php
require '../config/koneksi.php';
harus_login();
if (is_admin()) ke('dashboard.php');
$pesan = '';
if (isset($_POST['kirim'])) {
    cek_token();
    $foto = upload($_FILES['foto']);
    if ($foto) {
        query('INSERT INTO laporan (user_id, kategori_id, judul, isi, foto) VALUES (?, ?, ?, ?, ?)',
              [$_SESSION['id'], $_POST['kategori'], $_POST['judul'], $_POST['isi'], $foto]);
        ke('dashboard.php');
    }
    $pesan = 'Foto harus JPG/PNG, maksimal 2 MB';
}
require '../config/header.php';
?>
<form method="post" enctype="multipart/form-data" class="box">
    <h1>Buat Laporan</h1>
    <p class="pesan"><?= aman($pesan) ?></p>
    <?= token() ?>
    <select name="kategori" required>
        <?php foreach (query('SELECT * FROM kategori') as $k): ?>
            <option value="<?= $k['id'] ?>"><?= aman($k['nama']) ?></option>
        <?php endforeach; ?>
    </select>
    <input name="judul" placeholder="Judul" maxlength="100" required>
    <textarea name="isi" placeholder="Isi laporan" rows="5" required></textarea>
    <input type="file" name="foto" accept=".jpg,.jpeg,.png" required>
    <button name="kirim">Kirim</button>
</form>
<?php require '../config/footer.php';
