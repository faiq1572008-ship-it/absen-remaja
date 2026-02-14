<?php 
session_start();
if(isset($_SESSION['role'])) {
    header("location: dashboard_".$_SESSION['role'].".php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Absensi Remaja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&family=Amiri:ital@0;1&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1b4332; /* Hijau islami yang dalam/profesional */
            --accent-color: #d4af37;  /* Gold */
            --bg-gradient: linear-gradient(135deg, #081c15 0%, #1b4332 100%);
        }

        body { 
            background: #f4f7f6;
            min-height: 100vh;
            display: flex;
            align-items: center; /* Menjaga kartu tetap di tengah vertikal */
            align-items: center;
            font-family: 'Quicksand', sans-serif;
            padding: 40px 0; /* Memberikan jarak agar tidak mepet atas/bawah di layar kecil */
        }

        .login-wrapper {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15); /* Shadow lebih lembut dan dalam */
            max-width: 900px; /* Membatasi lebar maksimal agar tidak terlalu lebar di monitor besar */
        }

        /* Bagian Sisi Kiri (Visual/Religius) */
        .login-info-side {
            background: var(--bg-gradient);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }

        .login-info-side::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('https://www.transparenttextures.com/patterns/islamic-art.png');
            opacity: 0.1;
        }

        .arabic-quote {
            font-family: 'Amiri', serif;
            font-size: 1.8rem;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        /* Bagian Sisi Kanan (Form) */
        .login-form-side {
            padding: 50px 40px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 18px;
            border: 1px solid #e0e0e0;
            background: #fcfcfc;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(27, 67, 50, 0.1);
        }

        .btn-login {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #2d6a4f;
            transform: translateY(-2px);
            color: white;
        }

        .divider {
            height: 1px;
            background: #eee;
            margin: 25px 0;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: rgba(27, 67, 50, 0.05);
            color: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        @media (max-width: 768px) {
            .login-info-side { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-11">
            <div class="login-wrapper row g-0">
                
                <div class="col-md-5 login-info-side text-center text-md-start">
                    <div style="position: relative; z-index: 2;">
                        <h4 class="fw-bold mb-4">Absensi Remaja</h4>
                        <div class="arabic-quote mt-5">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</div>
                        <p class="fst-italic opacity-75">"Niatkan setiap langkahmu mencari ilmu sebagai bentuk ibadah kepada Allah SWT."</p>
                        <div class="mt-5 pt-5">
                            <small class="opacity-50">Menanam Kedisiplinan,<br>Menuai Keberkahan.</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 login-form-side">
                    <div class="text-center mb-4">
                        <div class="icon-box">
                            <i class="bi bi-shield-check" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold">Selamat Datang</h3>
                        <p class="text-muted small">Silakan masuk menggunakan akun Anda</p>
                    </div>

                    <form action="proses_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">USERNAME</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Username Anda" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-login w-100 shadow-sm">
                            Masuk Sekarang
                        </button>
                    </form>

                    <div class="divider"></div>

                    <div class="text-center">
                        <p class="small text-muted mb-1">Belum memiliki akun?</p>
                        <a href="register.php" class="text-decoration-none fw-bold" style="color: var(--primary-color);">Daftar Siswa Baru</a>
                    </div>
                </div>

            </div>
            <div class="text-center mt-4">
                <small class="text-muted fst-italic">"Barangsiapa yang menempuh jalan untuk mencari ilmu, maka Allah akan mudahkan baginya jalan menuju surga." (HR. Muslim)</small>
            </div>
        </div>
    </div>
</div>

</body>
</html>