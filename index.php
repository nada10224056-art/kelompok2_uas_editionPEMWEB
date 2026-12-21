<?php
require 'api/middleware.php';
if (role() === 'admin' || role() === 'barber') { header('Location: ' . role() . '.php'); exit; }
cekDanHanguskanAntrean();
$s = setting();
$layanan = q("SELECT * FROM layanan");
$barber = q("SELECT id_user,nama FROM users WHERE role='barber'");
$aturan = "Jeda antar jadwal barber yang sama {$s['jeda_booking_menit']} menit setelah durasi layanan. Terlambat lebih dari {$s['toleransi_hangus_menit']} menit, antrean otomatis hangus.";

wajib('pelanggan');
    kepala('Dashboard');
    $a = q("SELECT b.*,l.nama_layanan,u.nama barber FROM booking b JOIN layanan l USING(id_layanan) JOIN users u ON u.id_user=b.id_barber
            WHERE b.id_pelanggan=? AND b.status IN " . AKTIF . " LIMIT 1", $_SESSION['id_user'])[0] ?? null; ?>
<main class="grid two">
 <section class="card"><h2>Booking jadwal</h2><p class="muted"><?= e($aturan) ?></p>
  <?= form('booking') ?>
   <label>Layanan<select name="layanan"><?php foreach ($layanan as $l) echo "<option value='{$l['id_layanan']}'>".e($l['nama_layanan'])." ({$l['durasi_menit']} mnt), Rp ".number_format($l['harga'],0,',','.')."</option>"; ?></select></label>
   <label>Barber<select name="barber" id="barber"><?php foreach ($barber as $b) echo "<option value='{$b['id_user']}'>".e($b['nama'])."</option>"; ?></select></label>
   <label>Tanggal<input type="date" name="tanggal" id="tanggal" min="<?= date('Y-m-d') ?>" required></label>
   <label>Jam<input type="time" name="waktu" required></label>
   <p id="slot" class="muted" data-jeda="<?= (int)$s['jeda_booking_menit'] ?>">Pilih tanggal untuk melihat jadwal terisi.</p>
   <button class="btn" <?= $a ? 'disabled' : '' ?>>Booking sekarang</button></form>
 </section>
 <aside class="card ticket"><?php if ($a): ?>
  <p>Nomor antrean Anda</p><strong class="nomor">A-<?= sprintf('%02d', $a['nomor_antrean']) ?></strong><?= badge($a['status']) ?>
  <p><?= e($a['nama_layanan']) ?> bersama <?= e($a['barber']) ?><br><?= date('d M Y, H:i', strtotime($a['tanggal_booking'].' '.$a['waktu_booking'])) ?> WIB</p>
  <?php if ($a['status'] === 'Menunggu Antrean') echo "<p class='muted'>Datang sebelum ".date('H:i', strtotime($a['batas_hangus']))." WIB</p>".tombol('batal', $a['id_booking'], 'Batalkan antrean', 'ghost'); ?>
 <?php else: ?><p>Belum ada antrean aktif. Isi form untuk mengambil nomor.</p><?php endif; ?></aside>
</main>
<?php kaki();
