<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama     = $_POST['nama'];
    $nis      = $_POST['nis'];
    $kelas    = $_POST['kelas'];
    $no_wa    = $_POST['no_wa'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Disarankan gunakan password_hash() untuk keamanan
    $role     = 'siswa';

    // Cek apakah username/NIS sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR nis='$nis'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username atau NIS sudah terdaftar!'); window.location='register.php';</script>";
    } else {
        $query = "INSERT INTO users (nama, nis, kelas, no_wa, username, password, role) 
                  VALUES ('$nama', '$nis', '$kelas', '$no_wa', '$username', '$password', '$role')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pendaftaran Berhasil! Silahkan Login'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>