<?php
require_once __DIR__ . '/../config/config.php';
mysqli_report(MYSQLI_REPORT_OFF);
if (!env('DB_NAME') || !env('DB_USER')) { error_log('DB_NAME/DB_USER belum diatur'); http_response_code(500); exit('Konfigurasi server belum lengkap.'); }
$conn = @new mysqli(env('DB_HOST', 'localhost'), env('DB_USER'), env('DB_PASS', ''), env('DB_NAME'), (int)env('DB_PORT', 3306));
if ($conn->connect_errno) { error_log('DB: ' . $conn->connect_error); http_response_code(500); exit('Layanan sedang tidak tersedia.'); }
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');
$conn->query("SET time_zone = '" . $conn->real_escape_string(env('DB_TZ', '+07:00')) . "'");

function q($sql, ...$p) {
    global $conn;
    $s = $conn->prepare($sql);
    if ($p) $s->bind_param(str_repeat('s', count($p)), ...$p);
    $s->execute();
    $r = $s->get_result();
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : $s->affected_rows;
}
