<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != "admin") {
    header("location: login.php");
    exit;
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("location: admin_siswa.php");
}

// Logika Pencarian
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
    $query = "SELECT * FROM users WHERE role='siswa' AND (nama LIKE '%$keyword%' OR nis LIKE '%$keyword%') ORDER BY nama ASC";
} else {
    $query = "SELECT * FROM users WHERE role='siswa' ORDER BY nama ASC";
}
$siswa = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-body: #f4f7f6;
            --bg-sidebar: #ffffff;
            --text-main: #333333;
            --text-bright: #212529;
            --text-muted: #6c757d;
            --card-bg: #ffffff;
            --border-color: #dee2e6;
            --input-bg: #ffffff;
        }

        [data-theme="dark"] {
            --bg-body: #0b0e14;
            --bg-sidebar: #111827;
            --text-main: #ffffff;
            --text-bright: #ffffff;
            --text-muted: #9ca3af;
            --card-bg: #111827;
            --border-color: #1f2937;
            --input-bg: #1f2937;
        }

        .nama-siswa { color: var(--text-bright); }
        .text-muted { color: var(--text-muted) !important; }

        body { background-color: var(--bg-body); color: var(--text-main); transition: 0.3s; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; width: 240px; position: fixed; top: 0; left: 0; background-color: var(--bg-sidebar); border-right: 1px solid var(--border-color); padding-top: 20px; z-index: 1000; }
        .sidebar h4 { color: var(--text-main); padding: 0 25px; margin-bottom: 30px; font-weight: bold; }
        .sidebar .nav-link { color: var(--text-muted); padding: 12px 25px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border-left: 4px solid #3b82f6; }
        .main-content { margin-left: 240px; padding: 30px; }
        
        /* Style Tambahan untuk Search Bar */
        .search-container {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .form-control-custom {
            background-color: var(--input-bg);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 8px;
        }
        .form-control-custom:focus {
            background-color: var(--input-bg);
            color: var(--text-main);
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }

        .card-custom { background-color: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; }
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
        <a class="nav-link active" href="admin_siswa.php"><i class="bi bi-people me-2"></i> Data Siswa</a>
        <a class="nav-link" href="admin_rekap.php"><i class="bi bi-calendar-check me-2"></i> Rekap</a>
        <hr class="mx-3" style="border-color: var(--border-color)">
        <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <h2 class="fw-bold mb-4">Manajemen Siswa</h2>

    <div class="search-container shadow-sm">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 border-color" style="border: 1px solid var(--border-color);">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="cari" class="form-control form-control-custom border-start-0" 
                           placeholder="Cari berdasarkan nama" 
                           value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 shadow-sm">Cari</button>
            </div>
            <?php if($keyword != ""): ?>
            <div class="col-12">
                <small class="text-muted">Menampilkan hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($keyword); ?>"</strong></small>
                <a href="admin_siswa.php" class="text-decoration-none small ms-2 text-danger">Bersihkan</a>
            </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="row">
        <?php
        if(mysqli_num_rows($siswa) > 0){
            while($s = mysqli_fetch_assoc($siswa)){
        ?>
        <div class="col-md-6 mb-3">
            <div class="card card-custom shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 fw-bold nama-siswa"><?php echo $s['nama']; ?></h6>
                        <small class="text-muted d-block">NIS: <?php echo $s['nis']; ?></small>
                        <small class="text-muted">WA: <?php echo $s['no_wa']; ?></small>
                    </div>
                    <a href="?hapus=<?php echo $s['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Hapus siswa ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo '<div class="col-12 text-center py-5"><i class="bi bi-emoji-frown display-1 text-muted"></i><p class="mt-3 text-muted">Data siswa tidak ditemukan.</p></div>';
        } 
        ?>
    </div>
</div>

<script src="theme-switcher.js"></script>
</body>
</html>