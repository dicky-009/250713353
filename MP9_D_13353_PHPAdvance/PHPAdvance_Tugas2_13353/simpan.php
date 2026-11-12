<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul  = trim($_POST['judul'] ?? '');
    $genre  = trim($_POST['genre'] ?? '');
    $rating = trim($_POST['rating'] ?? '');

    if ($judul === '' || $genre === '' || $rating === '') {
        echo "<p style='color:red;'>Harap lengkapi semua data.</p>";
    } elseif (!is_numeric($rating) || $rating < 1 || $rating > 10) {
        echo "<p style='color:red;'>Rating harus berupa angka 1 sampai 10.</p>";
    } else {
        $stmt = mysqli_prepare($conn, 'INSERT INTO film (judul, genre, rating) VALUES (?, ?, ?)');
        if ($stmt) {
            $rating_int = (int) $rating;
            mysqli_stmt_bind_param($stmt, 'ssi', $judul, $genre, $rating_int);
            mysqli_stmt_execute($stmt);

            echo '<p>Data berhasil disimpan (' . mysqli_stmt_affected_rows($stmt) . ' baris).</p>';
            mysqli_stmt_close($stmt);
        } else {
            echo '<p style="color:red;">Gagal menyiapkan statement database.</p>';
        }
    }
} else {
    echo '<p>Silahkan isi formulir terlebih dahulu.</p>';
}
?>

<a href="index.html">Kembali</a>
