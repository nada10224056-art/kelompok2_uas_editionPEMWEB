<?php
require 'api/middleware.php';
cekDanHanguskanAntrean();
$s = setting();
$layanan = q("SELECT * FROM layanan");
$barber = q("SELECT id_user,nama FROM users WHERE role='barber'");
$aturan = "Jeda antar jadwal barber yang sama {$s['jeda_booking_menit']} menit setelah durasi layanan. Terlambat lebih dari {$s['toleransi_hangus_menit']} menit, antrean otomatis hangus.";

kepala('Potong rambut tanpa antre lama'); ?>
<section class="hero"><h1>Datang pas giliran.<br>Pulang lebih rapi.</h1>
 <p>Pilih barber dan jam dari rumah, lalu datang sesuai jadwal.</p>
 <a class="btn" href="index.php">Booking sekarang</a> <a class="btn ghost" href="#gaya">Lihat gaya cukuran</a></section>
<main>
 <section id="gaya"><h2>Katalog gaya cukuran</h2><div class="filter">
  <?php foreach (['Semua','Fade & Taper','Textured','Classic','Trendy'] as $i=>$k) echo "<button type='button' class='".($i?'':'on')."' data-f='".e($k)."'>".e($k)."</button>"; ?></div>
  <div class="grid three"><?php foreach (q("SELECT * FROM gaya_cukuran") as $g): ?>
   <article class="card gaya" data-k="<?= e($g['kategori']) ?>"><img src="<?= e($g['gambar']) ?>" alt="<?= e($g['nama_gaya']) ?>">
    <h3><?= e($g['nama_gaya']) ?></h3><p><?= e($g['deskripsi']) ?></p><p class="muted"><?= e($g['styling_notes']) ?></p></article>
  <?php endforeach; ?></div></section>
 <section id="layanan"><h2>Layanan dan harga</h2><div class="grid three"><?php foreach ($layanan as $l): ?>
  <article class="card"><?php if ($l['gambar']) echo "<img src='".e($l['gambar'])."' alt=''>"; ?><h3><?= e($l['nama_layanan']) ?></h3><p class="muted"><?= e($l['deskripsi']) ?></p>
  <p class="harga">Rp <?= number_format($l['harga'],0,',','.') ?></p><p><?= (int)$l['durasi_menit'] ?> menit</p></article><?php endforeach; ?></div></section>
 <section><h2>Kapster kami</h2><div class="grid three"><?php foreach ($barber as $b) echo "<article class='card kapster'><span>".e(substr($b['nama'],0,1))."</span><h3>".e($b['nama'])."</h3></article>"; ?></div></section>
 <section><h2>Cara booking dari jauh</h2><ol class="alur"><li>Daftar atau masuk sebagai pelanggan.</li><li>Pilih layanan, barber, tanggal, dan jam.</li><li>Simpan nomor antrean Anda, lalu datang tepat waktu.</li></ol><p class="muted"><?= e($aturan) ?></p></section>
</main>
<?php kaki(); 
