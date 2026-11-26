<?php
require 'includes/init.php';
require 'includes/layout.php';
$user = require_login();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('aksi') === 'selesai') {
        // Hanya pembuat permintaan atau admin yang boleh menutup
        query("UPDATE permintaan_darurat SET status = 'terpenuhi' WHERE id_permintaan = ? AND (id_user = ? OR ? = 'admin')",
            [(int) post('id'), $user['id_user'], $user['role']]);
        flash('Permintaan ditandai terpenuhi');
        redirect('darurat.php');
    }
    $gol = post('golongan_darah');
    $rh = post('rhesus');
    $jumlah = (int) post('jumlah_kantong');
    $lokasi = post('lokasi');
    $kontak = post('kontak');
    if (!in_array($gol, ['A','B','AB','O'], true) || !in_array($rh, ['+','-'], true)) $errors[] = 'Pilih golongan darah dan rhesus.';
    if ($jumlah < 1 || $jumlah > 20) $errors[] = 'Jumlah kantong 1-20.';
    if ($lokasi === '' || mb_strlen($lokasi) > 150) $errors[] = 'Lokasi wajib diisi.';
    if (!preg_match('/^\+?[0-9]{8,15}$/', $kontak)) $errors[] = 'Nomor kontak harus 8-15 digit.';
    if (!$errors) {
        query('INSERT INTO permintaan_darurat (id_user, golongan_darah, rhesus, jumlah_kantong, lokasi, kontak) VALUES (?,?,?,?,?,?)',
            [$user['id_user'], $gol, $rh, $jumlah, $lokasi, $kontak]);
        flash('Permintaan darurat terkirim');
        redirect('darurat.php');
    }
}
$list = query("SELECT * FROM permintaan_darurat WHERE status = 'aktif' ORDER BY created_at DESC")->fetchAll();
page_start('Darurat'); ?>
<p><a href="beranda.php">← Beranda</a></p>
<h1>Permintaan Darurat</h1>
<?php errors($errors); ?>
<?php if (!$list): ?><p class="muted">Tidak ada permintaan aktif.</p><?php endif; ?>
<?php foreach ($list as $r): ?>
<div class="card urgent">
  <b>Butuh <?= e($r['golongan_darah'] . $r['rhesus']) ?> · <?= (int) $r['jumlah_kantong'] ?> kantong</b>
  <small><?= e($r['lokasi']) ?></small>
  <em><a href="tel:<?= e($r['kontak']) ?>">Hubungi <?= e($r['kontak']) ?></a></em>
  <?php if ($r['id_user'] == $user['id_user'] || $user['role'] === 'admin'): ?>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="selesai"><input type="hidden" name="id" value="<?= (int) $r['id_permintaan'] ?>"><button class="btn outline">Tandai terpenuhi</button></form>
  <?php endif; ?>
</div>
<?php endforeach; ?>
<h3>Buat permintaan</h3>
<form method="post">
  <?= csrf_field() ?>
  <label>Golongan darah<select name="golongan_darah" required><option value="">Pilih</option><option>A</option><option>B</option><option>AB</option><option>O</option></select></label>
  <label>Rhesus<select name="rhesus" required><option value="">Pilih</option><option>+</option><option>-</option></select></label>
  <label>Jumlah kantong<input type="number" name="jumlah_kantong" min="1" max="20" required></label>
  <label>Lokasi / rumah sakit<input name="lokasi" maxlength="150" required></label>
  <label>Nomor kontak<input type="tel" name="kontak" maxlength="20" required></label>
  <button class="btn">Kirim Permintaan</button>
</form>
<?php page_end('beranda');
