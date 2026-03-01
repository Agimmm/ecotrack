<?php
require 'config.php'; // Pastikan file koneksi database sudah ada

if (isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // 1. Cek apakah password dan konfirmasi cocok
    if ($password !== $confirm) {
        echo "<script>alert('Konfirmasi password tidak cocok!'); window.history.back();</script>";
        exit();
    }

    // 2. Cek apakah email sudah terdaftar
    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        echo "<script>alert('Email sudah terdaftar! Gunakan email lain.'); window.history.back();</script>";
        exit();
    }

    // 3. Hash password untuk keamanan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 4. Simpan ke database
    $query = "INSERT INTO users (username, email, password) VALUES ('$fullname', '$email', '$hashed_password')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href='login.html';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>