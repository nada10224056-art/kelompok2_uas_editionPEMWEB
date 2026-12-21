<?php
require 'api/middleware.php'; wajib('barber');
cekDanHanguskanAntrean();
$rows = q("SELECT b.*,l.nama_layanan,u.nama FROM booking b JOIN layanan l USING(id_layanan) JOIN users u ON u.id_user=b.id_pelanggan
  WHERE b.id_barber=? AND b.status IN " . AKTIF . " ORDER BY tanggal_booking,waktu_booking", $_SESSION['id_user']);
kepala('Panel Barber'); ?>
<meta http-equiv="refresh" content="60">
<main><h2>Antrean aktif Anda (<?= count($rows) ?>)</h2>
<?php if (!$rows) echo "<p class='muted'>Belum ada antrean. Halaman diperbarui tiap 1 menit.</p>";
foreach ($rows as $b): ?>
 <article class="card baris"><strong class="nomor">A-<?= sprintf('%02d',$b['nomor_antrean']) ?></strong>
  <div><h3><?= e($b['nama']) ?></h3><p><?= e($b['nama_layanan']) ?>, <?= date('d M H:i', strtotime($b['tanggal_booking'].' '.$b['waktu_booking'])) ?> WIB</p><?= badge($b['status']) ?></div>
  <?= $b['status'] === 'Menunggu Antrean' ? tombol('layani',$b['id_booking'],'Mulai Layani') : tombol('selesai',$b['id_booking'],'Selesai') ?></article>
<?php endforeach; ?></main>
<?php kaki();
