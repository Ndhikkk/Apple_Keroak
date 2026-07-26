<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apple Keroak | Welcome</title>

    <!-- Bootstrap & Gentelella -->
    <link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="build/css/custom.min.css" rel="stylesheet">

    <!-- ======= ENHANCED ELEGANT UI STYLE ======= -->
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #495057;
            overflow-x: hidden;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #28a745, #007bff, #6f42c1);
            background-size: 300% 300%;
            animation: gradientShift 8s ease infinite;
            color: #fff;
            padding: 80px 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        .hero h1 {
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            font-size: 3rem;
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.95;
            line-height: 1.6;
        }

        .hero .btn {
            background: rgba(255,255,255,0.2);
            border: 2px solid #fff;
            color: #fff;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
        }

        .hero .btn:hover {
            background: #fff;
            color: #007bff;
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* ANIMATIONS */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* PANEL */
        .x_panel {
            border-radius: 20px;
            border: none !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .x_panel:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .x_title h2 {
            color: #343a40;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .x_panel .x_title {
            border-bottom: 3px solid #dee2e6;
            padding-bottom: 15px;
        }

        /* CARD MENU */
        .menu-card {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.4s ease;
            border-left: 6px solid #28a745;
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(40,167,69,0.1), transparent);
            transition: left 0.5s ease;
        }

        .menu-card:hover::before {
            left: 100%;
        }

        .menu-card i {
            font-size: 32px;
            color: #28a745;
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }

        .menu-card h4 {
            font-weight: 600;
            margin-top: 10px;
            color: #495057;
            transition: color 0.3s ease;
        }

        .menu-card p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            border-left-color: #007bff;
        }

        .menu-card:hover i,
        .menu-card:hover h4 {
            color: #007bff;
        }

        /* FOOTER */
        footer {
            margin-top: 60px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            color: #6c757d;
            text-align: center;
            font-size: 0.9rem;
        }

        /* RESPONSIVE ADJUSTMENTS */
        @media (max-width: 768px) {
            .hero {
                padding: 50px 20px;
            }
            .hero h1 {
                font-size: 2.5rem;
            }
            .menu-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
<div class="container body">
    <div class="main_container">

        <div class="right_col" role="main">

            <!-- HERO SECTION -->
            <div class="hero text-center">
                <h1><i class="fa fa-apple"></i> Apple Keroak</h1>
                <p>Sistem Informasi untuk manajemen karyawan, produk, produksi,
                   dan distribusi secara cepat, rapi, dan terintegrasi.</p>
                <br>
                <a href="/login" class="btn">
                    <i class="fa fa-sign-in"></i> Mulai Sekarang
                </a>
            </div>

            <!-- CONTENT -->
            <div class="row">

                <!-- ADMIN -->
                <div class="col-md-6 col-sm-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2><i class="fa fa-user-shield"></i> Menu Admin</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">

                            <div class="menu-card">
                                <i class="fa fa-users"></i>
                                <h4>Manajemen Karyawan</h4>
                                <p>Tambah, ubah, dan kelola data karyawan perusahaan dengan efisiensi tinggi.</p>
                            </div>

                            <div class="menu-card">
                                <i class="fa fa-cubes"></i>
                                <h4>Manajemen Produk</h4>
                                <p>Kelola produk secara terstruktur, akurat, dan mudah diakses.</p>
                            </div>

                            <div class="menu-card">
                                <i class="fa fa-bar-chart"></i>
                                <h4>Laporan & Rekap</h4>
                                <p>Lihat rekap data produksi dan distribusi dengan visualisasi yang jelas.</p>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- KARYAWAN -->
                <div class="col-md-6 col-sm-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2><i class="fa fa-briefcase"></i> Menu Karyawan</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">

                            <div class="menu-card">
                                <i class="fa fa-industry"></i>
                                <h4>Input Produksi</h4>
                                <p>Catat hasil produksi harian dengan mudah dan real-time.</p>
                            </div>

                            <div class="menu-card">
                                <i class="fa fa-truck"></i>
                                <h4>Input Distribusi</h4>
                                <p>Masukkan data distribusi produk ke pelanggan secara akurat.</p>
                            </div>

                            <div class="menu-card">
                                <i class="fa fa-file-text-o"></i>
                                <h4>Lihat Rekap</h4>
                                <p>Pantau hasil kerja dan rekap harian dengan detail lengkap.</p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- FOOTER -->
            <footer>
                <i class="fa fa-copyright"></i> Apple Keroak - 2025 | Case 6
            </footer>

        </div>
    </div>
</div>

<!-- Scripts -->
<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="build/js/custom.min.js"></script>
</body>
</html>