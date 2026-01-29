<?php
$host = 'localhost';
$dbname = 'login_db';
$username = 'root'; //  username MySQL
$password = ''; // password MySQL 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
<<?php
// Konfigurasi koneksi database
$host = 'localhost';           // Host database
$dbname = 'hijabgrak_db';      // Nama database (sesuai yang Anda sebutkan)
$username = 'root';            // Username MySQL
$password = '';                // Password MySQL (kosong jika default XAMPP)

try {
    // Membuat koneksi PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Jika berhasil, koneksi tersedia untuk digunakan di file lain
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>