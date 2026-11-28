== ATLOF - Atma Lost & Found == 
Web untuk laporan barang hilang dan ditemukan di lingkungan UAJY.

== Cara menjalankan ==
1. Ekstrak folder ke htdocs XAMPP.
2. Nyalakan Apache dan MySQL di XAMPP.
3. Buka http://localhost/phpmyadmin, lalu import database/atlof_db.sql.
   File SQL sudah berisi tabel dan akun contoh, jadi tidak perlu isi data satu-satu.
4. Buka http://localhost/nama_file/index.xhtml

== Akun bawaan untuk login ==
1. CS Kampus 1 - cs1uajy@gmail.com - cs1uajyATLOF
2. CS Kampus 2 - cs2uajy@gmail.com - cs2uajyATLOF 
3. CS Kampus 3 - cs3uajy@gmail.com - cs3uajyATLOF 
4. CS Kampus 4 - cs4uajy@gmail.com - cs4uajyATLOF 
5. Kelvin (user) - kelvin@students.uajy.ac.id - Password123!
6. Nadia (user) - nadia@students.uajy.ac.id - Password123!
7. Petugas kampus (user) - petugas@uajy.ac.id - Password123!

Akun CS hanya bisa mengelola titipan barang sesuai kampusnya.

== Bagian penting project ==
- index.xhtml: tampilan ATLOF
- css/style.css: pengaturan tampilan
- js/app.js: interaksi halaman dan permintaan data ke PHP
- .php: login, registrasi, profil, laporan, proses serah terima
- database/atlof_db.sql: tabel users, laporan, serah_terima, dan akun awal.
- images/: ikon dan gambar kategori barang
- uploads/laporan/: tempat foto barang yang sudah diunggah
- .htaccess: URL folder otomatis membuka index.xhtml

== Fitur utama ==
- Daftar, masuk, keluar, lihat/edit profil, dan ganti password
- Buat, lihat, edit, hapus laporan barang
- Cari dan filter laporan di katalog
- Dashboard CS untuk penerimaan dan pengembalian barang
- Riwayat serah terima sesuai kampus CS