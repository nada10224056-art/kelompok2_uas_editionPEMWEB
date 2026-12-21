<?php
/* API Gateway: routing, cek method, CSRF, dan hak akses sebelum ke backend */
require 'api/middleware.php';
cekDanHanguskanAntrean();

$rute = [ // aksi => [role yang boleh, halaman kembali]
 'login'=>['','login.php'], 'register'=>['','login.php'], 'logout'=>['*','login.php'],
 'booking'=>['pelanggan','index.php'], 'batal'=>['pelanggan','index.php'],
 'layani'=>['barber','barber.php'], 'selesai'=>['barber','barber.php'],
 'edit'=>['admin','admin.php'], 'hapus'=>['admin','admin.php'], 'setting'=>['admin','admin.php'],
];
$r = $_GET['r'] ?? '';

if ($r === 'slot') { // GET JSON: jadwal terisi
    header('Content-Type: application/json');
    if (!role()) { http_response_code(401); exit('[]'); }
    exit(json_encode(q("SELECT TIME_FORMAT(b.waktu_booking,'%H:%i') jam, l.durasi_menit durasi FROM booking b JOIN layanan l USING(id_layanan)
        WHERE b.id_barber=? AND b.tanggal_booking=? AND b.status IN " . AKTIF . " ORDER BY jam", $_GET['barber'] ?? 0, $_GET['tanggal'] ?? '')));
}
if (!isset($rute[$r]) || $_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(404); exit('Rute tidak ditemukan'); }
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit('Sesi kedaluwarsa, muat ulang halaman.'); }
[$boleh, $kembali] = $rute[$r];
if ($boleh && $boleh !== '*') wajib($boleh);

$p = function ($k) { return trim((string)($_POST[$k] ?? '')); };
$id = (int)($_POST['id'] ?? 0);
$uid = $_SESSION['id_user'] ?? 0;
$pesan = '';

switch ($r) {
case 'login':
    $u = q("SELECT * FROM users WHERE email=? AND role=?", $p('email'), $p('role'))[0] ?? null;
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password'])) { $pesan = 'Email, password, atau role salah.'; break; }
    if (password_needs_rehash($u['password'], PASSWORD_DEFAULT))
        q("UPDATE users SET password=? WHERE id_user=?", password_hash($_POST['password'], PASSWORD_DEFAULT), $u['id_user']);
    session_regenerate_id(true);
    foreach (['id_user','nama','role'] as $k) $_SESSION[$k] = $u[$k];
    $kembali = ['admin'=>'admin.php','barber'=>'barber.php','pelanggan'=>'index.php'][$u['role']];
    break;
case 'register':
    if (!$p('nama') || !$p('email') || strlen($_POST['password'] ?? '') < 6) $pesan = 'Lengkapi data, password minimal 6 karakter.';
    elseif (q("SELECT 1 FROM users WHERE email=?", $p('email'))) $pesan = 'Email / No. HP sudah terdaftar.';
    else { q("INSERT INTO users (nama,email,password) VALUES (?,?,?)", $p('nama'), $p('email'), password_hash($_POST['password'], PASSWORD_DEFAULT)); $pesan = 'Pendaftaran berhasil, silakan masuk.'; }
    break;
case 'logout': $_SESSION = []; session_destroy(); header('Location: login.php'); exit;
case 'booking': $pesan = buatBooking($uid, $p('layanan'), $p('barber'), $p('tanggal'), $p('waktu')); break;
case 'batal':
    $pesan = q("UPDATE booking SET status='Dibatalkan' WHERE id_booking=? AND id_pelanggan=? AND status='Menunggu Antrean'", $id, $uid) ? 'Antrean dibatalkan.' : 'Antrean tidak bisa dibatalkan.';
    break;
case 'layani':
    $pesan = q("UPDATE booking SET status='Sedang Dilayani' WHERE id_booking=? AND id_barber=? AND status='Menunggu Antrean' AND tanggal_booking=?", $id, $uid, date('Y-m-d')) ? 'Pelayanan dimulai.' : 'Hanya antrean hari ini yang bisa dilayani.';
    break;
case 'selesai':
    q("UPDATE booking SET status='Selesai' WHERE id_booking=? AND id_barber=? AND status='Sedang Dilayani'", $id, $uid); $pesan = 'Pelayanan selesai.';
    break;
case 'hapus': q("DELETE FROM booking WHERE id_booking=?", $id); $pesan = 'Data dihapus.'; break;
case 'setting':
    $jeda = max(10, min(15, (int)$p('jeda'))); $tol = max(10, min(15, (int)$p('toleransi')));
    q("UPDATE pengaturan_antrean SET jeda_booking_menit=?, toleransi_hangus_menit=? WHERE id_pengaturan=1", $jeda, $tol);
    q("UPDATE booking SET batas_hangus=TIMESTAMP(tanggal_booking,waktu_booking) + INTERVAL ? MINUTE WHERE status='Menunggu Antrean'", $tol);
    $pesan = 'Pengaturan disimpan.'; break;
case 'edit':
    $mulai = jadwal($p('tanggal'), $p('waktu')); $st = $p('status');
    $durasi = durasiValid($p('layanan'), $p('barber'));
    if (!$mulai || !$durasi || !in_array($st, ['Menunggu Antrean','Sedang Dilayani','Selesai','Hangus','Dibatalkan'], true)) { $pesan = 'Data tidak valid.'; break; }
    if (in_array($st, ['Menunggu Antrean','Sedang Dilayani'], true) && bentrok($p('barber'), $mulai, $durasi, $id)) { $pesan = 'Jadwal bentrok dengan jeda barber.'; break; }
    q("UPDATE booking SET id_layanan=?, id_barber=?, tanggal_booking=?, waktu_booking=?, status=?, batas_hangus=?, waktu_hangus=IF(?='Hangus', NOW(), NULL) WHERE id_booking=?",
      $p('layanan'), $p('barber'), substr($mulai,0,10), substr($mulai,11), $st, batasHangus($mulai), $st, $id);
    $pesan = 'Perubahan disimpan.'; break;
}
cekDanHanguskanAntrean();
$_SESSION['flash'] = $pesan;
header("Location: $kembali");
