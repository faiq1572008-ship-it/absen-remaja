<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $login = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($login);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($login);
        
        // Simpan data ke session
        $_SESSION['id_user']  = $data['id'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['nis']      = $data['nis'];
        $_SESSION['kelas']    = $data['kelas'];
        $_SESSION['role']     = $data['role'];

        // Cek Role untuk mengarahkan halaman
        if ($data['role'] == "admin") {
            header("location: dashboard_admin.php");
        } else if ($data['role'] == "siswa") {
            header("location: dashboard_siswa.php");
        }
    } else {
        echo "<script>alert('Login Gagal! Username atau Password Salah'); window.location='login.php';</script>";
    }
}
?>