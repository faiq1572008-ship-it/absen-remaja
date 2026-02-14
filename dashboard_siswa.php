<?php
session_start();
include 'koneksi.php';

// Atur zona waktu
date_default_timezone_set('Asia/Jakarta');

// Proteksi halaman
if ($_SESSION['role'] != "siswa") {
    header("location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama    = $_SESSION['nama'];
$nis     = $_SESSION['nis'];
$kelas   = $_SESSION['kelas'];
$tanggal_hari_ini = date('Y-m-d');

// Ambil input filter jika ada
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// 1. Cek apakah hari ini sudah absen
$cek_absen = mysqli_query($conn, "SELECT * FROM absensi WHERE user_id='$id_user' AND tanggal='$tanggal_hari_ini'");
$sudah_absen = mysqli_num_rows($cek_absen);

// 2. Ambil data histori berdasarkan filter
$query_histori = mysqli_query($conn, "SELECT * FROM absensi 
    WHERE user_id='$id_user' 
    AND MONTH(tanggal) = '$filter_bulan' 
    AND YEAR(tanggal) = '$filter_tahun' 
    ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f3f5; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border-radius: 15px; border: none; }
        .btn-check:checked + .btn-outline-primary { background-color: #0d6efd; color: white; }
        /* Mengatur warna hover/checked untuk masing-masing tombol */
        .btn-check:checked + .btn-outline-warning { background-color: #ffc107; color: #000; }
        .btn-check:checked + .btn-outline-info { background-color: #0dcaf0; color: #000; }
        
        .table-responsive { border-radius: 10px; overflow: hidden; }
        .badge-status { width: 80px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-person-circle me-2"></i> Halo, <?php echo $nama; ?></span>
        <a href="logout.php" class="btn btn-sm btn-light text-danger fw-bold">Keluar</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-custom shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Absensi Hari Ini</h5>
                    <p class="text-muted small"><?php echo date('d F Y'); ?></p>
                    <hr>

                    <?php if ($sudah_absen > 0): ?>
                        <div class="alert alert-success text-center py-4">
                            <i class="bi bi-check-circle-fill display-4 d-block mb-2"></i>
                            <strong>Terima Kasih!</strong><br>
                            Status kehadiran Anda hari ini telah tercatat.
                        </div>
                    <?php else: ?>
                        <form action="proses_absen.php" method="POST">
                            <div class="mb-4">
                                <label class="form-label d-block fw-bold mb-3">Pilih Status Kehadiran:</label>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <input type="radio" class="btn-check" name="status" id="hadir" value="Hadir" checked>
                                        <label class="btn btn-outline-primary w-100 py-2 fw-bold" for="hadir">HADIR</label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="status" id="izin" value="Izin">
                                        <label class="btn btn-outline-warning w-100 py-2 fw-bold" for="izin">IZIN</label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="status" id="sakit" value="Sakit">
                                        <label class="btn btn-outline-info w-100 py-2 fw-bold" for="sakit">SAKIT</label>
                                    </div>
                                    </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Keterangan Tambahan</label>
                                <textarea name="keterangan" class="form-control" rows="2" placeholder="Isi alasan jika Izin atau Sakit..."></textarea>
                            </div>
                            <button type="submit" name="submit_absen" class="btn btn-success w-100 btn-lg shadow mt-2">KIRIM ABSENSI</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-custom shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3"><i class="bi bi-clock-history me-2"></i>Histori Kehadiran</h5>
                    
                    <form method="GET" class="row g-2 mb-4 p-3 bg-light rounded-3 border">
                        <div class="col-6 col-md-4">
                            <label class="small fw-bold text-muted">Bulan</label>
                            <select name="bulan" class="form-select form-select-sm">
                                <?php
                                $bulan_arr = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
                                foreach ($bulan_arr as $val => $nama_bln) {
                                    $sel = ($val == $filter_bulan) ? 'selected' : '';
                                    echo "<option value='$val' $sel>$nama_bln</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="small fw-bold text-muted">Tahun</label>
                            <select name="tahun" class="form-select form-select-sm">
                                <?php
                                $thn_skrg = date('Y');
                                for ($i = $thn_skrg; $i >= $thn_skrg - 2; $i--) {
                                    $sel = ($i == $filter_tahun) ? 'selected' : '';
                                    echo "<option value='$i' $sel>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm w-100 mt-2 mt-md-0">Tampilkan</button>
                        </div>
                    </form>

                    <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-hover align-middle">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                    <th>Ket.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($query_histori) == 0): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data absensi.</td></tr>
                                <?php endif; ?>

                                <?php while($h = mysqli_fetch_assoc($query_histori)): 
                                    // Menentukan warna badge
                                    if($h['status'] == 'Hadir') $bg = "bg-success";
                                    elseif($h['status'] == 'Izin') $bg = "bg-warning text-dark";
                                    elseif($h['status'] == 'Sakit') $bg = "bg-info text-dark";
                                    else $bg = "bg-danger"; // Untuk Alfa dari Admin
                                ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($h['tanggal'])); ?></td>
                                    <td><small><?php echo ($h['status'] == 'Alfa') ? '--:--' : $h['jam']; ?></small></td>
                                    <td><span class="badge <?php echo $bg; ?> badge-status"><?php echo $h['status']; ?></span></td>
                                    <td><small class="text-muted"><?php echo !empty($h['keterangan']) ? $h['keterangan'] : '-'; ?></small></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>