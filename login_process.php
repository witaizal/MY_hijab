<?php
session_start();
require 'db.php'; // Pastikan db.php sudah ada dan benar (lihat panduan sebelumnya)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Username dan password harus diisi.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare('SELECT id, password, verified FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Cek apakah akun terverifikasi
            if ($user['verified'] == 1) {
                // Login berhasil: simpan session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                // Jangan redirect di sini, biarkan JavaScript menangani
                echo json_encode(['status' => 'success', 'message' => 'Login berhasil!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Akun belum terverifikasi.']);
            }
        } else {
            // Login gagal
            echo json_encode(['status' => 'error', 'message' => 'Username atau password salah.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error database: ' . $e->getMessage()]);
    }
} else {
    // Jika akses langsung tanpa POST, arahkan ke login
    header("Location: login.php");
    exit;
}
?>