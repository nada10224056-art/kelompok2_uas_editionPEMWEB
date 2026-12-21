<?php
require 'api/middleware.php'; wajib('admin');
cekDanHanguskanAntrean();
$s = setting();
$n = q("SELECT COALESCE(SUM(status IN " . AKTIF . "),0) Aktif, COALESCE(SUM(status='Selesai'),0) Selesai, COALESCE(SUM(status='Hangus'),0) Hangus FROM booking")[0];
$ed = q("SELECT * FROM booking WHERE id_booking=?", (int)($_GET['edit'] ?? 0))[0] ?? null;
$rows = q("SELECT b.*,l.nama_layanan,u.nama pelanggan,x.nama barber FROM booking b JOIN layanan l USING(id_layanan)
  JOIN users u ON u.id_user=b.id_pelanggan JOIN users x ON x.id_user=b.id_barber ORDER BY tanggal_booking DESC, waktu_booking");
function opsi($list, $pilih) { foreach ($list as $v=>$t) echo "<option value='".e($v)."'".($v==$pilih?' selected':'').">".e($t)."</option>"; }
kepala('Panel Admin'); ?>
<main><h2>Ringkasan antrean</h2><div class="grid three"><?php foreach ($n as $k=>$v) echo "<div class='card'><p>$k</p><strong class='nomor'>".(int)$v."</strong></div>"; ?></div>
<section class="card"><h3>Pengaturan antrean</h3><?= form('setting') ?><div class="grid two">
 <label>Jeda booking (menit)<input type="number" name="jeda" min="10" max="15" value="<?= (int)$s['jeda_booking_menit'] ?>"></label>
 <label>Toleransi hangus (menit)<input type="number" name="toleransi" min="10" max="15" value="<?= (int)$s['toleransi_hangus_menit'] ?>"></label></div><button class="btn">Simpan pengaturan</button></form></section>
<?php if ($ed): ?><section class="card"><h3>Edit antrean A-<?= sprintf('%02d',$ed['nomor_antrean']) ?></h3><?= form('edit') ?><input type="hidden" name="id" value="<?= (int)$ed['id_booking'] ?>">
 <label>Layanan<select name="layanan"><?php opsi(array_column(q("SELECT * FROM layanan"),'nama_layanan','id_layanan'), $ed['id_layanan']); ?></select></label>
 <label>Barber<select name="barber"><?php opsi(array_column(q("SELECT * FROM users WHERE role='barber'"),'nama','id_user'), $ed['id_barber']); ?></select></label>
 <label>Tanggal<input type="date" name="tanggal" value="<?= e($ed['tanggal_booking']) ?>"></label>
 <label>Jam<input type="time" name="waktu" value="<?= e(substr($ed['waktu_booking'],0,5)) ?>"></label>
 <label>Status<select name="status"><?php $st=['Menunggu Antrean','Sedang Dilayani','Selesai','Hangus','Dibatalkan']; opsi(array_combine($st,$st), $ed['status']); ?></select></label>
 <button class="btn">Simpan perubahan</button> <a href="admin.php">Batal</a></form></section><?php endif; ?>
<div class="scroll"><table><tr><th>Jadwal</th><th>No</th><th>Pelanggan</th><th>Layanan</th><th>Barber</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $b): ?><tr><td><?= date('d M Y H:i', strtotime($b['tanggal_booking'].' '.$b['waktu_booking'])) ?></td><td>A-<?= sprintf('%02d',$b['nomor_antrean']) ?></td>
<td><?= e($b['pelanggan']) ?></td><td><?= e($b['nama_layanan']) ?></td><td><?= e($b['barber']) ?></td><td><?= badge($b['status']) ?></td>
<td class="aksi"><a class="btn ghost" href="?edit=<?= (int)$b['id_booking'] ?>">Edit</a><?= tombol('hapus',$b['id_booking'],'Hapus','bahaya') ?></td></tr><?php endforeach; ?></table></div></main>
<?php kaki();
