<?php
// Tampilkan semua error
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'config.php';

// DEBUGGING: Lihat apa yang dikirim oleh form
echo "<h3>Debug Info:</h3>";
echo "<pre>";
echo "Isi POST: "; print_r($_POST);
echo "Isi FILES: "; print_r($_FILES);
echo "Isi SESSION: "; print_r($_SESSION);
echo "</pre><hr>";

// Cek apakah tombol submit ditekan
if (isset($_POST['submit_report'])) {
    
    // Cek Session (Pastikan kamu sudah login)
    if (!isset($_SESSION['user_id'])) {
        die("<b>Error:</b> Kamu belum login. Silakan login kembali di <a href='login.html'>sini</a>.");
    }

    $user_id     = $_SESSION['user_id'];
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $location    = mysqli_real_escape_string($conn, $_POST['location']);
    $category    = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Upload Gambar
    $image_name  = $_FILES['image']['name'];
    $tmp_name    = $_FILES['image']['tmp_name'];
    $error       = $_FILES['image']['error'];
    
    $final_image_path = "";

    if ($error === 0) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $img_ex = pathinfo($image_name, PATHINFO_EXTENSION);
        $new_img_name = uniqid("IMG-", true).'.'.strtolower($img_ex);
        $upload_path = 'uploads/' . $new_img_name;

        if (move_uploaded_file($tmp_name, $upload_path)) {
            $final_image_path = $upload_path;
        } else {
            die("<b>Error:</b> Gagal memindahkan file ke folder 'uploads'. Periksa izin folder.");
        }
    }

    // Simpan ke DB
    $sql = "INSERT INTO reports (user_id, title, description, location, category, image_path) 
            VALUES ('$user_id', '$title', '$description', '$location', '$category', '$final_image_path')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Laporan Berhasil!'); window.location.href='upload.html';</script>";
    } else {
        die("<b>Error Database:</b> " . mysqli_error($conn));
    }

} else {
    echo "<b>Pesan:</b> Tombol 'submit_report' tidak terdeteksi. <br>";
    echo "Pastikan tag &lt;button&gt; di upload.html memiliki atribut <b>name='submit_report'</b>.";
}
?>