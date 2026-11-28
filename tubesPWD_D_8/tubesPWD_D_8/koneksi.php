<?php
/*
   Koneksi PHP ke database ATLOF.
*/

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'atlof_db';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Kalau koneksi gagal, kirim pesan error.
    if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
        ]);
        exit;
    }
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Gunakan utf8mb4 supaya karakter teks terbaca.
mysqli_set_charset($conn, 'utf8mb4');
