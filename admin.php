<?php
require 'includes/init.php';
require 'includes/layout.php';
$user = require_login();
if ($user['role'] !== 'admin') { http_response_code(403); exit('Khusus admin.'); }
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('aksi') === 'selesai') {
        query("UPDATE pendaftaran_donor SET status = 'selesai' WHERE id_pendaftaran = ? AND status = 'terdaftar'", [(int) post('id')]);
        flash('Donor ditandai selesai');
        redirect('admin.php');
    }
    $judul = post('judul');
    $lokasi = post('lokasi');
    $mulai = strtotime(post('mulai'));
    $selesai = strtotime(post('selesai'));
    $kuota = (int) post('kuota');
    if ($judul === '' || $lokasi === '' || !$mulai || !$selesai || $selesai <= $mulai || $kuota < 1)
        $errors[] = 'Lengkapi data. Waktu selesai harus setelah waktu mulai.';
    if (!$errors) {
        query('INSERT INTO jadwal_donor (judul, lokasi, waktu_mulai, waktu_selesai, kuota) VALUES (?,?,?,?,?)',
            [mb_substr($judul, 0, 150), mb_substr($lokasi, 0, 150), date('Y-m-d H:i:s', $mulai), date('Y-m-d H:i:s', $selesai), $kuota]);
        flash('Jadwal ditambahkan');
        redirect('admin.php');
    }
}
$peserta = query("SELECT d.id_pendaftaran, p.nama_lengkap, p.golongan_darah, p.rhesus, j.judul FROM pendaftaran_donor d
    JOIN pendonor p USING (id_pendonor) JOIN jadwal_donor j USING (id_jadwal)
    WHERE d.status = 'terdaftar' ORDER BY j.waktu_mulai, p.nama_lengkap")->fetchAll();
page_start('Admin'); ?>
<p><a href="beranda.php">← Beranda</a></p>
<h1>Kelola Jadwal</h1>
<?php errors($errors); ?>
<form method="post">
  <?= csrf_field() ?>
  <label>Judul<input name="judul" maxlength="150" required></label>
  <label>Lokasi<input name="lokasi" maxlength="150" required></label>
  <label>Waktu mulai<input type="datetime-local" name="mulai" required></label>
  <label>Waktu selesai<input type="datetime-local" name="selesai" required></label>
  <label>Kuota<input type="number" name="kuota" min="1" required></label>
  <button class="btn">Tambah Jadwal</button>
</form>
<h3>Peserta terdaftar</h3>
<?php if (!$peserta): ?><p class="muted">Belum ada peserta.</p><?php endif; ?>
<?php foreach ($peserta as $r): ?>
<div class="card">
  <b><?= e($r['nama_lengkap']) ?></b><small><?= e($r['judul']) ?> · <?= e($r['golongan_darah']) ?> / <?= e($r['rhesus']) ?></small>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="selesai"><input type="hidden" name="id" value="<?= (int) $r['id_pendaftaran'] ?>"><button class="btn outline">Tandai selesai</button></form>
</div>
<?php endforeach;
page_end('beranda');
