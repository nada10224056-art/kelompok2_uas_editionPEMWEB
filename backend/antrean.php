<?php
require_once __DIR__ . '/koneksi.php';
const AKTIF = "('Menunggu Antrean','Sedang Dilayani')";

function setting() {
    return q("SELECT * FROM pengaturan_antrean WHERE id_pengaturan=1")[0]
        ?? ['jeda_booking_menit' => 15, 'toleransi_hangus_menit' => 15];
}
function cekDanHanguskanAntrean() {
    $now = date('Y-m-d H:i:s');
    return q("UPDATE booking SET status='Hangus', waktu_hangus=? WHERE status='Menunggu Antrean'
       AND COALESCE(batas_hangus, TIMESTAMP(tanggal_booking,waktu_booking) + INTERVAL ? MINUTE) < ?",
       $now, setting()['toleransi_hangus_menit'], $now);
}
function batasHangus($mulai) {
    return date('Y-m-d H:i:s', strtotime($mulai) + setting()['toleransi_hangus_menit'] * 60);
}
/* Bentrok bila rentang (durasi + jeda) dua booking pada barber yang sama beririsan */
function bentrok($barber, $mulai, $durasi, $kecuali = 0) {
    $jeda = (int) setting()['jeda_booking_menit'];
    return (bool) q("SELECT b.id_booking FROM booking b JOIN layanan l USING(id_layanan)
        WHERE b.id_barber=? AND b.id_booking<>? AND b.status IN " . AKTIF . "
        AND ? < TIMESTAMP(b.tanggal_booking,b.waktu_booking) + INTERVAL (l.durasi_menit + $jeda) MINUTE
        AND TIMESTAMP(b.tanggal_booking,b.waktu_booking) < ? + INTERVAL " . ((int)$durasi + $jeda) . " MINUTE",
        $barber, $kecuali, $mulai, $mulai);
}
function durasiValid($layanan, $barber) {
    $l = q("SELECT durasi_menit FROM layanan WHERE id_layanan=?", $layanan);
    $b = q("SELECT id_user FROM users WHERE id_user=? AND role='barber'", $barber);
    return ($l && $b) ? $l[0]['durasi_menit'] : 0;
}
function jadwal($tgl, $jam) {
    $t = strtotime("$tgl $jam");
    return $t ? date('Y-m-d H:i:s', $t) : null;
}
function buatBooking($user, $layanan, $barber, $tgl, $jam) {
    $mulai = jadwal($tgl, $jam);
    $durasi = durasiValid($layanan, $barber);
    if (!$mulai || !$durasi) return 'Data booking tidak valid.';
    if (strtotime($mulai) <= time()) return 'Pilih waktu yang belum lewat.';
    // Kunci agar dua orang tidak mengambil slot/nomor yang sama bersamaan
    if (!q("SELECT GET_LOCK('uno_booking',5) k")[0]['k']) return 'Server sibuk, coba lagi.';
    try {
        if (q("SELECT 1 FROM booking WHERE id_pelanggan=? AND status IN " . AKTIF, $user))
            return 'Anda masih punya antrean aktif.';
        if (bentrok($barber, $mulai, $durasi)) return 'Slot bentrok atau terlalu mepet. Pilih jam atau barber lain.';
        $tanggal = substr($mulai, 0, 10);
        $no = q("SELECT COALESCE(MAX(nomor_antrean),0)+1 n FROM booking WHERE tanggal_booking=?", $tanggal)[0]['n'];
        q("INSERT INTO booking (id_pelanggan,id_layanan,id_barber,tanggal_booking,waktu_booking,nomor_antrean,batas_hangus)
           VALUES (?,?,?,?,?,?,?)", $user, $layanan, $barber, $tanggal, substr($mulai, 11), $no, batasHangus($mulai));
        return 'Booking berhasil!';
    } finally { q("SELECT RELEASE_LOCK('uno_booking')"); }
}
