<?php
session_start();
require 'config.php'; // Mengambil koneksi database

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Mencari user berdasarkan email
    $query  = "SELECT * FROM users WHERE email = ?";
    $stmt   = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Verifikasi password yang di-hash
        if (password_verify($password, $row['password'])) {
            // Login Berhasil! Simpan data ke session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            header("Location: dashboard.php"); // Pastikan dashboard kamu .php
            exit();
        } else {
            echo "<script>alert('Password salah!'); window.location='login.html';</script>";
        }
    } else {
        echo "<script>alert('Email tidak terdaftar!'); window.location='login.html';</script>";
    }
}
?>