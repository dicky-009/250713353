<?php
/*
   Proses keluar akun dan menghapus sesi login
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kosongkan data sesi
$_SESSION = [];

// Hapus cookie sesi kalau tersedia
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Akhiri sesi login
session_destroy();

// Cek apakah JavaScript meminta hasil JSON
$isJsonRequest = (
    (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
    (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
    (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
);

if ($isJsonRequest) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'  => 'success',
        'message' => 'Berhasil keluar.'
    ]);
    exit;
}

header('Location: index.xhtml');
exit;
