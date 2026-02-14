<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa - Absensi Remaja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1b4332;
            --accent-color: #d4af37;
        }
        body { 
            background: #f4f7f6; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Quicksand', sans-serif;
            padding: 50px 0;
        }
        .register-card {
            background: white;
            border: none;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .reg-header {
            background: linear-gradient(135deg, #081c15 0%, #1b4332 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .section-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 5px;
            margin-bottom: 20px;
            margin-top: 10px;
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 15px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(27, 67, 50, 0.1);
            border-color: var(--primary-color);
        }
        .btn-register {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-register:hover {
            background: #2d6a4f;
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="register-card shadow-lg">
                <div class="reg-header">
                    <h3 class="fw-bold mb-0">Daftar Akun Baru</h3>
                    <p class="small opacity-75 mb-0 mt-2">Bergabunglah dalam kebaikan dan kedisiplinan</p>
                </div>
                
                <div class="p-4 p-md-5">
                    <form action="proses_register.php" method="POST">
                        
                        <div class="section-title">Profil Siswa</div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KK" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">NIS</label>
                                <input type="number" name="nis" class="form-control" placeholder="Nomor Induk" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Kelas</label>
                                <select name="kelas" class="form-select" required>
                                    <option value="" selected disabled>Pilih Kelas</option>
                                    <option value="Kelas A">Kelas A</option>
                                    <option value="Kelas B">Kelas B</option>
                                    <option value="Kelas C">Kelas C</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">No. WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted small">+62</span>
                                <input type="number" name="no_wa" class="form-control bg-light border-start-0 ps-1" placeholder="8123456xxx" required>
                            </div>
                        </div>

                        <div class="section-title">Keamanan Akun</div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Untuk login" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label small fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn btn-register w-100 shadow-sm mb-3">
                            Daftar Sekarang
                        </button>
                        
                        <div class="text-center">
                            <small class="text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold" style="color: var(--primary-color);">Login di sini</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>