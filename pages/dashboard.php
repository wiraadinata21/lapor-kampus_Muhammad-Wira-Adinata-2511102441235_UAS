<?php
require '../config/koneksi.php';
harus_login();
$cari = '%' . trim($_GET['cari'] ?? '') . '%';
$sql = 'SELECT laporan.*, kategori.nama AS kategori, users.username
        FROM laporan
        JOIN kategori ON kategori.id = laporan.kategori_id
        JOIN users ON users.id = laporan.user_id
        WHERE judul LIKE ?';
$data = [$cari];
if (!is_admin()) {   // mahasiswa hanya melihat miliknya
    $sql .= ' AND user_id = ?';
    $data[] = $_SESSION['id'];
}
$hasil = query($sql . ' ORDER BY laporan.id DESC', $data);
require '../config/header.php';
?>
<h1>Daftar Laporan</h1>
<form class="cari">
    <input name="cari" placeholder="Cari judul laporan" value="<?= aman($_GET['cari'] ?? '') ?>">
    <button>Cari</button>
</form>
<section class="grid">
<?php while ($d = mysqli_fetch_assoc($hasil)): ?>
    <article class="box">
        <img src="../assets/uploads/<?= aman($d['foto']) ?>" alt="Bukti">
        <h3><?= aman($d['judul']) ?></h3>
        <small><?= aman($d['kategori']) ?> - <?= aman($d['username']) ?></small>
        <span class="<?= aman($d['status']) ?>"><?= aman($d['status']) ?></span>
        <p><?= nl2br(aman($d['isi'])) ?></p>
        <p><b>Tanggapan:</b> <?= aman($d['tanggapan'] ?: '-') ?></p>
        <?php if (is_admin() || $d['status'] === 'Pending'): ?>
            <a class="tombol" href="edit.php?id=<?= $d['id'] ?>"><?= is_admin() ? 'Tanggapi' : 'Edit' ?></a>
            <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus?')">
                <?= token() ?>
                <button class="merah" name="id" value="<?= $d['id'] ?>">Hapus</button>
            </form>
        <?php endif; ?>
    </article>
<?php endwhile; ?>
</section>
<?php require '../config/footer.php';
