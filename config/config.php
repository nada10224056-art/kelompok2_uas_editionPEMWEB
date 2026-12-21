<?php
// Muat variabel dari environment server, atau dari file env (urutan: UNO_ENV_FILE, ../uno.env di luar webroot, config/.env)
foreach (array_filter([getenv('UNO_ENV_FILE'), dirname(__DIR__, 2) . '/uno.env', __DIR__ . '/.env']) as $f) {
    if (is_readable($f)) { foreach (parse_ini_file($f) ?: [] as $k => $v) putenv("$k=$v"); break; }
}
function env($k, $d = null) { $v = getenv($k); return ($v === false || $v === '') ? $d : $v; }
date_default_timezone_set(env('APP_TZ', 'Asia/Jakarta'));
ini_set('display_errors', env('APP_DEBUG') === '1' ? '1' : '0');
ini_set('log_errors', '1');
set_exception_handler(function ($e) { error_log($e); http_response_code(500); exit('Terjadi kesalahan server. Coba lagi nanti.'); });
