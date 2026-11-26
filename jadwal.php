<?php
require 'includes/init.php';
require 'includes/layout.php';
$user = require_login();
$p = pendonor($user['id_user']);
if (!$p) redirect('profil.php');
$now = date('Y-m-d H:i:s');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) post('id_jadwal');
    $pdo->beginTransaction();
    // FOR UPDATE mengunci baris agar kuota tidak terlampaui saat banyak yang mendaftar
    $j = query('SELECT * FROM jadwal_donor WHERE id_jadwal = ? AND waktu_selesai >= ? FOR UPDATE', [$id, $now])->fetch();
    $msg = 'Jadwal tidak tersedia';
    if ($j && post('aksi') === 'batal') {
        query("UPDATE pendaftaran_donor SET status = 'batal' WHERE id_pendonor = ? AND id_jadwal = ? AND status = 'terdaftar'", [$p['id_pendonor'], $id]);
        $msg = 'Pendaftaran dibatalkan';
    } elseif ($j && !$p['bersedia_donor']) {
        $msg = 'Aktifkan kesediaan donor di menu Profil terlebih dahulu';
    } elseif ($j) {
        $terisi = query("SELECT COUNT(*) FROM pendaftaran_donor WHERE id_jadwal = ? AND status <> 'batal'", [$id])->fetchColumn();
        if ($terisi >= $j['kuota']) {
            $msg = 'Kuota sudah penuh';
        } else {
            query("INSERT INTO pendaftaran_donor (id_pendonor, id_jadwal) VALUES (?, ?)
                   ON DUPLICATE KEY UPDATE status = IF(status = 'batal', 'terdaftar', status)", [$p['id_pendonor'], $id]);
            $msg = 'Berhasil mendaftar jadwal donor';
        }
    }
    $pdo->commit();
    flash($msg);
    redirect('jadwal.php');
}

$list = query("SELECT j.*,
    (SELECT COUNT(*) FROM pendaftaran_donor d WHERE d.id_jadwal = j.id_jadwal AND d.status <> 'batal') AS terisi,
    (SELECT status FROM pendaftaran_donor d WHERE d.id_jadwal = j.id_jadwal AND d.id_pendonor = ?) AS status_saya
    FROM jadwal_donor j WHERE j.waktu_selesai >= ? ORDER BY j.waktu_mulai", [$p['id_pendonor'], $now])->fetchAll();
page_start('Jadwal'); ?>
<h1>Jadwal Donor</h1>
<?php if (!$list): ?><p class="muted">Belum ada jadwal.</p><?php endif; ?>
<?php foreach ($list as $j): $ikut = $j['status_saya'] === 'terdaftar'; ?>
<div class="card">
  <b><?= e($j['judul']) ?></b>
  <small><?= e(tanggal($j['waktu_mulai'])) ?> - <?= date('H:i', strtotime($j['waktu_selesai'])) ?> · <?= e($j['lokasi']) ?></small>
  <small>Terisi <?= (int) $j['terisi'] ?> dari <?= (int) $j['kuota'] ?></small>
  <?php if ($j['status_saya'] === 'selesai'): ?><em>Sudah selesai</em>
  <?php else: ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id_jadwal" value="<?= (int) $j['id_jadwal'] ?>">
    <input type="hidden" name="aksi" value="<?= $ikut ? 'batal' : 'daftar' ?>">
    <button class="btn <?= $ikut ? 'outline' : '' ?>" <?= !$ikut && $j['terisi'] >= $j['kuota'] ? 'disabled' : '' ?>><?= $ikut ? 'Batalkan' : ($j['terisi'] >= $j['kuota'] ? 'Penuh' : 'Daftar') ?></button>
  </form>
  <?php endif; ?>
</div>
<?php endforeach;
page_end('jadwal');
