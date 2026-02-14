<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != "admin") {
    header("location: login.php");
    exit;
}

$tanggal_ini = date('Y-m-d');

$q_total_siswa = mysqli_query($conn, "SELECT id FROM users WHERE role='siswa'");
$total_siswa   = mysqli_num_rows($q_total_siswa);

$q_sudah_absen = mysqli_query($conn, "SELECT id FROM absensi WHERE tanggal='$tanggal_ini'");
$sudah_absen   = mysqli_num_rows($q_sudah_absen);

if (isset($_POST['generate_alfa'])) {
    $query_alfa = "INSERT INTO absensi (user_id, nis, nama, kelas, tanggal, jam, status, keterangan)
                   SELECT id, nis, nama, kelas, '$tanggal_ini', '00:00:00', 'Alfa', 'Otomatis Sistem'
                   FROM users 
                   WHERE role='siswa' AND id NOT IN (SELECT user_id FROM absensi WHERE tanggal='$tanggal_ini')";
    mysqli_query($conn, $query_alfa);
    header("location: dashboard_admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        /* Variabel Warna Utama */
        :root {
            --bg-body: #f4f7f6;
            --bg-sidebar: #ffffff;
            --text-main: #333333;
            --text-muted: #6c757d;
            --card-bg: #ffffff;
            --border-color: #dee2e6;
            --table-head: #f8f9fa;
        }

        [data-theme="dark"] {
            --bg-body: #0b0e14;
            --bg-sidebar: #111827;
            --text-main: #ffffff;
            --text-muted: #9ca3af;
            --card-bg: #111827;
            --border-color: #1f2937;
            --table-head: #1f2937;
        }

        body { 
            background-color: var(--bg-body); 
            color: var(--text-main); 
            transition: all 0.3s ease;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar { 
            height: 100vh; width: 240px; position: fixed; top: 0; left: 0;
            background-color: var(--bg-sidebar); 
            border-right: 1px solid var(--border-color);
            padding-top: 20px;
            z-index: 1000;
        }

        .sidebar h4 { color: var(--text-main); padding: 0 25px; margin-bottom: 30px; font-weight: bold; }
        
        .nav-link { color: var(--text-muted); padding: 12px 25px; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { 
            background-color: rgba(59, 130, 246, 0.1); 
            color: #3b82f6; 
            border-left: 4px solid #3b82f6; 
        }

        .main-content { margin-left: 240px; padding: 30px; }

        /* Card & Table Styling */
        .card-stats { border: none; border-radius: 12px; padding: 25px; color: white; }
        .card-custom, .table-dark-custom { 
            background-color: var(--card-bg); 
            border: 1px solid var(--border-color); 
            border-radius: 12px;
            overflow: hidden;
        }

        .table { color: var(--text-main); }
        .table thead { background-color: var(--table-head); color: var(--text-muted); }
        .table td, .table th { border-color: var(--border-color); vertical-align: middle; }

        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; border-right: none; border-bottom: 1px solid var(--border-color); }
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4>Admin</h4>
    <div class="px-3 mb-4">
        <button id="theme-toggle" class="btn btn-outline-primary w-100 btn-sm">
            <i id="theme-icon" class="bi bi-moon-stars"></i> <span id="theme-text">Dark Mode</span>
        </button>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="dashboard_admin.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link" href="admin_siswa.php"><i class="bi bi-people me-2"></i> Data Siswa</a>
        <a class="nav-link" href="admin_rekap.php"><i class="bi bi-calendar-check me-2"></i> Rekap</a>
        <hr class="mx-3" style="color: var(--border-color)">
        <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <h2 class="fw-bold mb-1">Dashboard</h2>
    <p style="color: var(--text-muted)" class="mb-4">Selamat datang, <?php echo $_SESSION['nama']; ?></p>

    <form method="POST">
        <button type="submit" name="generate_alfa" class="btn btn-danger btn-sm mb-4 rounded-pill px-3" onclick="return confirm('Generate Alfa untuk siswa yang belum absen?')">
            Generate Alfa Pertemuan Ini
        </button>
    </form>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card-stats shadow-lg" style="background-color: #1e3a8a;">
                <h6 class="text-uppercase small fw-bold opacity-75">Total Siswa</h6>
                <h1 class="fw-bold mb-0"><?php echo $total_siswa; ?></h1>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-stats shadow-lg" style="background-color: #064e3b;">
                <h6 class="text-uppercase small fw-bold opacity-75">Sudah Absen Hari Ini</h6>
                <h1 class="fw-bold mb-0"><?php echo $sudah_absen; ?></h1>
            </div>
        </div>
    </div>

    <div class="table-dark-custom shadow-sm">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--border-color) !important;">
            <h6 class="mb-0 fw-bold">Data Absensi Hari Ini</h6>
            <span class="badge bg-secondary"><?php echo date('d-m-Y'); ?></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query_list = mysqli_query($conn, "SELECT * FROM absensi WHERE tanggal='$tanggal_ini' ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($query_list)) {
                        $badge = "bg-success"; 
                        if ($row['status'] == 'Izin') $badge = "bg-warning text-dark";
                        if ($row['status'] == 'Sakit') $badge = "bg-info text-dark";
                        if ($row['status'] == 'Alfa') $badge = "bg-danger";
                    ?>
                    <tr>
                        <td class="ps-3"><?php echo $no++; ?></td>
                        <td class="fw-bold"><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['kelas']; ?></td>
                        <td><span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo $row['status']; ?></span></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const toggleBtn = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const themeText = document.getElementById('theme-text');
    const htmlElem = document.documentElement;

    // Fungsi Update UI
    function updateUI(isDark) {
        if (isDark) {
            htmlElem.setAttribute('data-theme', 'dark');
            themeIcon.classList.replace('bi-moon-stars', 'bi-sun');
            themeText.innerText = "Light Mode";
            toggleBtn.classList.replace('btn-outline-primary', 'btn-outline-warning');
        } else {
            htmlElem.removeAttribute('data-theme');
            themeIcon.classList.replace('bi-sun', 'bi-moon-stars');
            themeText.innerText = "Dark Mode";
            toggleBtn.classList.replace('btn-outline-warning', 'btn-outline-primary');
        }
    }

    // Cek saat pertama kali Load
    const savedTheme = localStorage.getItem('theme') || 'light';
    updateUI(savedTheme === 'dark');

    // Event Klik
    toggleBtn.addEventListener('click', () => {
        const isDark = htmlElem.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        localStorage.setItem('theme', newTheme);
        updateUI(newTheme === 'dark');
    });
</script>

</body>
</html>