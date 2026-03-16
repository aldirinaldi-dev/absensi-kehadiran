<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $username = $_POST['user_name'];
    $password = $_POST['password'];

    // Gunakan md5 jika ingin sama dengan data kamu yang lama, 
    // tapi sangat disarankan pakai password_hash() untuk keamanan.
    $query = mysqli_query($conn, "INSERT INTO user (user_name, password) VALUES ('$username', '$password')");

    if ($query) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location='tambah_user.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>