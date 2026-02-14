<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != "admin") {
    header("location: login.php");
    exit;
}

// Ambil input filter
$filter_tgl = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Logika Query: Jika tanggal diisi, cari per hari. Jika kosong, cari per bulan.
if (!empty($filter_tgl)) {
    $query_str = "SELECT * FROM absensi WHERE tanggal='$filter_tgl' ORDER BY nama ASC";
    $judul_rekap = "Rekap Tanggal: " . date('d M Y', strtotime($filter_tgl));
} else {
    $query_str = "SELECT * FROM absensi WHERE MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun' ORDER BY tanggal DESC, nama ASC";
    $nama_bulan_indo = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    $judul_rekap = "Rekap Bulan: " . $nama_bulan_indo[(int)$bulan-1] . " $tahun";
}

$rekap = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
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

        .text-muted { color: var(--text-muted) !important; transition: 0.3s; }
        body { background-color: var(--bg-body); color: var(--text-main); transition: 0.3s; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; width: 240px; position: fixed; top: 0; left: 0; background-color: var(--bg-sidebar); border-right: 1px solid var(--border-color); padding-top: 20px; }
        .sidebar h4 { color: var(--text-main); padding: 0 25px; margin-bottom: 30px; font-weight: bold; }
        .sidebar .nav-link { color: var(--text-muted); padding: 12px 25px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border-left: 4px solid #3b82f6; }
        .main-content { margin-left: 240px; padding: 30px; }
        .card-custom, .table-custom { background-color: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
        .form-select-custom, .form-control-custom { background-color: var(--card-bg); border-color: var(--border-color); color: var(--text-main); }
        .table { color: var(--text-main); }
        .table thead { background-color: var(--table-head); }
        .table td, .table th { border-color: var(--border-color); }
        @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; } .main-content { margin-left: 0; padding: 15px; } }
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
        <a class="nav-link" href="dashboard_admin.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link" href="admin_siswa.php"><i class="bi bi-people me-2"></i> Data Siswa</a>
        <a class="nav-link active" href="admin_rekap.php"><i class="bi bi-calendar-check me-2"></i> Rekap</a>
        <hr class="mx-3" style="border-color: var(--border-color)">
        <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <h2 class="fw-bold mb-4">Rekap Absensi</h2>

    <form method="GET" class="card-custom shadow-sm p-3 mb-4 mx-1">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="small text-muted mb-1">Cari Per Tanggal</label>
                <input type="date" name="tanggal" class="form-control form-control-custom" value="<?php echo $filter_tgl; ?>">
            </div>
            <div class="col-md-3">
                <label class="small text-muted mb-1">Bulan (Jika tgl kosong)</label>
                <select name="bulan" class="form-select form-select-custom">
                    <?php
                    $nama_bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                    for($m=1; $m<=12; $m++){
                        $m_val = str_pad($m, 2, "0", STR_PAD_LEFT);
                        $selected = ($m_val == $bulan) ? 'selected' : '';
                        echo "<option value='$m_val' $selected>".$nama_bulan[$m-1]."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="small text-muted mb-1">Tahun</label>
                <select name="tahun" class="form-select form-select-custom">
                    <?php 
                    $y_skrg = date('Y');
                    for($y=$y_skrg; $y>=$y_skrg-1; $y--){
                        $sel_y = ($y == $tahun) ? 'selected' : '';
                        echo "<option value='$y' $sel_y>$y</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Filter</button>
                <a href="admin_rekap.php" class="btn btn-outline-secondary fw-bold">Reset</a>
            </div>
        </div>
    </form>

    <div class="mb-3 d-flex justify-content-between align-items-center px-1">
        <h5 class="fw-bold mb-0 text-muted"><?php echo $judul_rekap; ?></h5>
        <button onclick="window.print()" class="btn btn-sm btn-light border shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>

    <div class="table-custom shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($rekap) > 0) {
                        while($r = mysqli_fetch_assoc($rekap)){
                            $status = $r['status'];
                            if($status == 'Hadir') $badge = 'bg-success';
                            elseif($status == 'Sakit') $badge = 'bg-info text-dark';
                            elseif($status == 'Izin') $badge = 'bg-warning text-dark';
                            else $badge = 'bg-danger';
                        ?>
                        <tr>
                            <td class="ps-3 fw-bold"><?php echo $r['nama']; ?></td>
                            <td><?php echo $r['kelas']; ?></td>
                            <td><?php echo date('d M Y', strtotime($r['tanggal'])); ?></td>
                            <td>
                                <span class="badge <?php echo $badge; ?> rounded-pill px-3">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-5 text-muted'>
                                <i class='bi bi-info-circle d-block mb-2' style='font-size: 2rem;'></i>
                                Tidak ada data absensi untuk periode ini.
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="theme-switcher.js"></script>
</body>
</html>