<?php
session_start();
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta'); // Wajib ada agar jam akurat

if (isset($_POST['submit_absen'])) {
    $user_id    = $_SESSION['id_user'];
    $nama       = $_SESSION['nama'];
    $nis        = $_SESSION['nis'];
    $kelas      = $_SESSION['kelas'];
    $tanggal    = date('Y-m-d');
    $jam        = date('H:i:s');
    $status     = $_POST['status'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Di dalam proses_absen.php sebelum query INSERT
$cek_lagi = mysqli_query($conn, "SELECT id FROM absensi WHERE user_id='$id_user' AND tanggal='$tanggal_hari_ini'");
if(mysqli_num_rows($cek_lagi) > 0) {
    echo "<script>alert('Anda sudah absen hari ini!'); window.location='dashboard_siswa.php';</script>";
    exit;
}

    $query = "INSERT INTO absensi (user_id, nis, nama, kelas, tanggal, jam, status, keterangan) 
              VALUES ('$user_id', '$nis', '$nama', '$kelas', '$tanggal', '$jam', '$status', '$keterangan')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Absensi berhasil terkirim!'); window.location='dashboard_siswa.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>